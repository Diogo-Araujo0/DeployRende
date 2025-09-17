<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCaseModelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'profession_id' => 'required|integer|exists:professions,id',
            'training_type_id' => 'required|integer|exists:training_types,id',
            'case_type_id' => 'required|integer|exists:case_types,id',
            'specialty_id' => 'required|integer|exists:specialties,id',
            'title_practice' => 'required|string',
            'title_exam' => 'required|string',
            'duration_minutes' => 'required|integer',
            'preparation_minutes' => 'required|integer',
            'supports_guided' => 'required|boolean',
            'enabled' => 'required|boolean',
            'icon' => 'nullable|string',
            'patient_avatar_id' => 'nullable|string',
            'clinical_scene_id' => 'nullable|string',
            'outfit' => 'nullable|string',
            'description' => 'nullable|string',
            'patient_prompt' => 'nullable|string',
            'condition_name' => 'nullable|string',
            'settings' => 'nullable|array',
            'settings.durationMinutes' => 'required|integer|min:1|max:30',
            'settings.preparationMinutes' => 'required|integer|min:1|max:5',
            'settings.warningMinutes' => 'required|integer|min:1',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $settings = $this->input('settings');
            
            if ($settings && isset($settings['durationMinutes']) && isset($settings['warningMinutes'])) {
                $duration = (int) $settings['durationMinutes'];
                $warning = (int) $settings['warningMinutes'];
                
                if ($warning >= $duration) {
                    $validator->errors()->add(
                        'settings.warningMinutes',
                        '⚠️ Warning time must be less than duration time. Please enter a value smaller than ' . $duration . ' minutes.'
                    );
                }
            }
        });
    }
}
