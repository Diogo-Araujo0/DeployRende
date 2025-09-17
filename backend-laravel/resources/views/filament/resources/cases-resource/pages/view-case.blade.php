@php
    $case = $record;
    $settings = $case->settings ?? [];
    $lang = request()->query('lang', 'en');

    // Use FK relation for disease
    $disease = $case->disease;

    $patient = null;
    if ($case->patient_avatar_id) {
        $patient = \App\Models\Patient::where('avatar_id', $case->patient_avatar_id)->first();
    }

    $clinicalScene = null;
    if ($case->clinical_scene_id) {
        $clinicalScene = \App\Models\ClinicalScene::with('translations')->where('scene_id', $case->clinical_scene_id)->first();
    }

    $evaluationCriteria = $case->evaluationCriteria;
    // Agrupar critérios por type
    $criteriaByType = collect($evaluationCriteria)->groupBy('type');

    // Case translated fields
    $ct = $case->translateFor($lang, 'en');
    $titlePractice = $ct['title_practice'] ?? $case->title_practice;
    $titleExam = $ct['title_exam'] ?? $case->title_exam;
    $descText = $ct['description'] ?? $case->description;
    $promptText = $ct['patient_prompt'] ?? $case->patient_prompt;
@endphp

<style>
/* Inputs e textareas (apenas para visualização, não edição) */
.case-section, .case-section input, .case-section textarea, .case-section select, .case-section .bg-gray-50, .case-section .bg-gray-100, .card-section, .eye-exam-box {
    background: #fff !important;
    color: #222 !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 8px;
}
.case-section-title {
    color: #2563eb;
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 12px;
}
.case-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.case-list li {
    background: #f3f4f6;
    border-radius: 6px;
    margin-bottom: 8px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #222;
}
.case-list .badge {
    background: #2563eb;
    color: #fff;
    border-radius: 4px;
    padding: 2px 8px;
    font-size: 0.9em;
    font-weight: bold;
}
.card-section {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px #e5e7eb;
    padding: 24px 20px;
    margin-bottom: 24px;
    color: #222;
}
/* Corrigir caixas de texto longas */
.long-text-box {
    background: #f3f4f6 !important;
    color: #222 !important;
    border-radius: 8px;
    padding: 16px 14px;
    min-height: 70px;
    max-width: 100%;
    overflow-x: auto;
    word-break: break-word;
    white-space: pre-line;
    font-size: 1rem;
}
.disease-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #2563eb;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: background-color 0.2s;
}
.disease-link:hover {
    background: #1d4ed8;
    color: white;
}
</style>

<x-filament::page>
    <div class="bg-gradient-to-br from-blue-50 to-white min-h-screen py-8">

    <div class="max-w-4xl mx-auto py-8">
        <x-filament::card>
            @php
                // Header icon URL for round avatar - use configured default disk (prefer local/public)
                $headerIconUrl = null;
                if ($case->icon) {
                    try {
                        $disk = config('filesystems.default', 'public');
                        $diskConfig = config("filesystems.disks.$disk", []);
                        if ((($diskConfig['visibility'] ?? 'public') === 'private') && (($diskConfig['driver'] ?? null) === 's3')) {
                            $headerIconUrl = \Illuminate\Support\Facades\Storage::disk($disk)->temporaryUrl($case->icon, now()->addHours(2));
                        } else {
                            if ($disk === 'public') {
                                $headerIconUrl = '/storage/' . ltrim($case->icon, '/');
                            } else {
                                $headerIconUrl = \Illuminate\Support\Facades\Storage::disk($disk)->url($case->icon);
                            }
                        }
                    } catch (\Throwable $e) {
                        // Fallback to public disk URL if anything goes wrong
                        try {
                            $headerIconUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($case->icon);
                        } catch (\Throwable $e2) {
                            $headerIconUrl = null;
                        }
                    }
                }
            @endphp
            <div class="mb-2 flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    @if($headerIconUrl)
                        <img src="{{ $headerIconUrl }}" alt="Case Icon" class="h-20 w-20 rounded-full object-cover shadow border border-primary-200" />
                    @endif
                    <div>
                        <h2 class="text-3xl font-bold text-primary-700 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 014-4h3m4 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2v-5a2 2 0 012-2h2" /></svg>
                            {{ $titlePractice ?? 'Practice Title' }}
                        </h2>
                        @if(!empty($titleExam))
                            <div class="text-sm text-gray-600 mt-1">{{ $titleExam }}</div>
                        @endif
                    </div>
                </div>
                <div class="shrink-0">
                    @if($case->enabled)
                        <span class="inline-flex items-center gap-1 text-green-700 text-sm font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            Enabled
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 text-red-700 text-sm font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            Disabled
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 mb-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm max-w-full">
                    <span class="text-xs uppercase tracking-wide text-gray-500">Profession</span>
                    @php $pName = optional($case->profession)->translateFor($lang, 'en')['name'] ?? null; @endphp
                    <span class="font-medium truncate max-w-[220px]">{{ $pName ?? '-' }}</span>
                </span>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm max-w-full">
                    <span class="text-xs uppercase tracking-wide text-gray-500">Case Type</span>
                    @php $ctName = optional($case->caseType)->translateFor($lang, 'en')['name'] ?? null; @endphp
                    <span class="font-medium truncate max-w-[220px]">{{ $ctName ?? '-' }}</span>
                </span>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm max-w-full">
                    <span class="text-xs uppercase tracking-wide text-gray-500">Specialty</span>
                    @php $sName = optional($case->specialty)->translateFor($lang, 'en')['name'] ?? null; @endphp
                    <span class="font-medium truncate max-w-[220px]">{{ $sName ?? '-' }}</span>
                </span>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm max-w-full">
                    <span class="text-xs uppercase tracking-wide text-gray-500">Training Type</span>
                    @php $ttName = optional($case->trainingType)->translateFor($lang, 'en')['name'] ?? null; @endphp
                    <span class="font-medium truncate max-w-[220px]">{{ $ttName ?? '-' }}</span>
                </span>
            </div>
            <div x-data="{ tab: 'general' }">
                <div class="flex gap-2 mt-2 mb-6 flex-wrap">
                    <button @click="tab = 'general'" :class="tab === 'general' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-primary-700'" class="px-4 py-2 rounded font-semibold">General</button>
                    <button @click="tab = 'texts'" :class="tab === 'texts' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-primary-700'" class="px-4 py-2 rounded font-semibold">Texts</button>
                    <button @click="tab = 'criteria'" :class="tab === 'criteria' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-primary-700'" class="px-4 py-2 rounded font-semibold">Criteria</button>
                </div>
                <div x-show="tab === 'general'">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="card-section">
                            <div class="case-section-title flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                Patient Details
                            </div>
                            <div class="flex flex-wrap items-center gap-3 mt-3">
                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-gray-100 text-gray-700 max-w-full">
                                    <span class="text-xs uppercase tracking-wide text-gray-500">Patient</span>
                                    @if($patient)
                                        <a href="{{ route('filament.admin.resources.patients.view', $patient) }}" class="font-medium text-primary-700 hover:text-primary-900 truncate max-w-[220px]">{{ $patient->name }}</a>
                                    @else
                                        <span class="text-gray-400">Not found</span>
                                    @endif
                                </div>
                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-gray-100 text-gray-700 max-w-full">
                                    <span class="text-xs uppercase tracking-wide text-gray-500">Clinical Scene</span>
                                    @if($clinicalScene)
                                        @php $csName = $clinicalScene->translateFor($lang, 'en')['name'] ?? $clinicalScene->scene_id; @endphp
                                        <a href="{{ route('filament.admin.resources.clinical-scenes.view', $clinicalScene) }}" class="font-medium text-primary-700 hover:text-primary-900 truncate max-w-[220px]">{{ $csName }}</a>
                                    @else
                                        <span class="text-gray-400">Not found</span>
                                    @endif
                                </div>
                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-gray-100 text-gray-700 max-w-full">
                                    <span class="text-xs uppercase tracking-wide text-gray-500">Disease</span>
                                    @if($disease)
                                        @php $dName = $disease->translateFor($lang, 'en')['name'] ?? null; @endphp
                                        <a href="{{ route('filament.admin.resources.diseases.view', $disease) }}" class="font-medium text-primary-700 hover:text-primary-900 truncate max-w-[220px]">{{ $dName }}</a>
                                    @else
                                        <span class="text-gray-400">Not found</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-section">
                            <div class="case-section-title flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Settings
                            </div>
                            @if(count($settings))
                                <ul class="case-list">
                                    @foreach($settings as $k => $v)
                                        <li><b>{{ ucfirst($k) }}:</b> {{ $v }} min</li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-gray-400">No settings available.</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div x-show="tab === 'texts'">
                    <div class="card-section">
                        <div class="case-section-title flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16h8M8 12h8m-8-4h8M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
    Description
</div>
                        <div class="long-text-box">{{ $descText ?? '-' }}</div>
                    </div>
                    <div class="card-section">
                        <div class="case-section-title flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m10-4H7a2 2 0 00-2 2v2a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2z" /></svg>
    Patient Prompt
</div>
                        <div class="long-text-box">{{ $promptText ?? '-' }}</div>
                    </div>
                </div>
                <div x-show="tab === 'criteria'">
    <div class="card-section">
        <div class="case-section-title flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    Criteria
</div>
        @if($criteriaByType && $criteriaByType->count())
            @foreach($criteriaByType as $type => $criteria)
                <div style="margin: 18px 0 8px; font-weight:bold; color:#2563eb; border-bottom:1px solid #e5e7eb;">{{ ucfirst($type) }}</div>
                <ul class="case-list">
                    @foreach($criteria as $criterion)
                        @php $cName = $criterion->translateFor($lang, 'en')['name'] ?? null; @endphp
                        <li>
                            <b>{{ $cName ?? 'Criterion' }}:</b>
                            <span class="badge">{{ $criterion->pivot->weight }}%</span>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        @else
            <span class="text-gray-400">No evaluation criteria available.</span>
        @endif
    </div>
</div>
            </div>
            <div class="flex justify-end mt-8">
                <a href="{{ route('filament.admin.resources.cases.index') }}" class="filament-button bg-primary-600 text-white font-bold px-4 py-2 rounded shadow hover:bg-primary-700 flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
    Back to Cases
</a>
            </div>
        </x-filament::card>
    </div>
</x-filament::page>