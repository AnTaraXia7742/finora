@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
    'placeholder' => 'Select an option',
    'required' => false,
    'disabled' => false,
])

<div class="space-y-2">

    {{-- Label --}}
    <label
        for="{{ $name }}"
        class="flex items-center gap-2 text-sm font-semibold text-slate-700"
    >
        {{ $label }}

        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    {{-- Select --}}
    <div class="relative">

        <select
            id="{{ $name }}"
            name="{{ $name }}"

            @required($required)
            @disabled($disabled)

            {{ $attributes->merge([
                'class' => '
                    w-full
                    rounded-2xl
                    border
                    border-slate-300
                    bg-white
                    px-5
                    py-3.5
                    text-slate-800
                    shadow-sm
                    transition-all
                    duration-300
                    focus:border-indigo-500
                    focus:ring-4
                    focus:ring-indigo-100
                    focus:outline-none
                    disabled:bg-slate-100
                    disabled:text-slate-400
                '
            ]) }}
        >

            <option value="">

                {{ $placeholder }}

            </option>

            @foreach($options as $value => $text)

                <option
                    value="{{ $value }}"
                    @selected(old($name, $selected) == $value)
                >

                    {{ $text }}

                </option>

            @endforeach

        </select>

    </div>

    {{-- Validation --}}
    @error($name)

        <p class="text-sm font-medium text-red-500">

            {{ $message }}

        </p>

    @enderror

</div>