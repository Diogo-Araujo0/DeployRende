<div
    x-data="{
        content: $wire.entangle('data.content_weight') || 50,
        communication: $wire.entangle('data.communication_weight') || 50,
    }"
    class="w-full flex flex-col items-center gap-4"
>
    <label class="font-semibold text-lg">Content vs Communication Weight</label>
    <div class="text-sm text-gray-500">Define the percentage weight of Content and Communication in the final evaluation.</div>
    <div class="flex items-center gap-4 w-full max-w-md">
        <div class="flex flex-col items-center">
            <span class="text-sm">Content</span>
            <span x-text="(content === null ? 50 : content) + '%'"></span>
        </div>
        <input
            type="range"
            min="0"
            max="100"
            step="1"
            x-model="content"
            @input="communication = 100 - content; $wire.set('data.content_weight', content); $wire.set('data.communication_weight', communication); $refs.contentWeightInput.value = content; $refs.communicationWeightInput.value = communication;"
            class="w-full accent-blue-600"
        >
        <div class="flex flex-col items-center">
            <span class="text-sm">Communication</span>
            <span x-text="communication + '%'"></span>
        </div>
    </div>
</div>
<style>
    input[type="range"] {
        -webkit-appearance: none; /* Override default CSS styles */
        appearance: none;
        background: transparent;
        cursor: pointer;
        width: 100%;
    }

    input[type="range"]:focus {
        outline: none; /* Remove outline */
    }

    input[type="range"]::-webkit-slider-runnable-track {
        background: #ddd;
        border: none;
        border-radius: 0.5rem;
        height: 0.5rem;
    }

    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none; /* Override default look */
        appearance: none;
        background-color: #4F46E5; /* Use Filament's primary color */
        border: none;
        border-radius: 50%;
        height: 1.25rem;
        width: 1.25rem;
        margin-top: -0.375rem; /* Half the height of the thumb */
        transition: background-color 0.15s ease-in-out;
    }

    input[type="range"]::-moz-range-track {
        background: #ddd;
        border: none;
        border-radius: 0.5rem;
        height: 0.5rem;
    }

    input[type="range"]::-moz-range-thumb {
        background-color: #4F46E5; /* Use Filament's primary color */
        border: none;
        border-radius: 50%;
        height: 1.25rem;
        width: 1.25rem;
    }

    input[type="range"]::-ms-track {
        background: transparent;
        border-color: transparent;
        border-width: 0.625rem 0;
        color: transparent;
        height: 0.5rem;
    }

    input[type="range"]::-ms-fill-lower {
        background: #777;
        border-radius: 1rem;
    }

    input[type="range"]::-ms-fill-upper {
        background: #ddd;
        border-radius: 1rem;
    }

    input[type="range"]::-ms-thumb {
        background-color: #4F46E5; /* Use Filament's primary color */
        border: none;
        border-radius: 50%;
        height: 1.25rem;
        width: 1.25rem;
    }
</style>