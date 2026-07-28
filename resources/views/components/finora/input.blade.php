<div>

    @if($label)
        <label
            for="{{ $name }}"
            class="mb-2 block text-sm font-medium text-gray-700"
        >
            {{ $label }}
        </label>
    @endif

    <input

        type="{{ $type }}"

        name="{{ $name }}"

        id="{{ $name }}"

        {{ $attributes->merge([

            'class' =>
                'w-full rounded-xl border-gray-300 shadow-sm
                focus:border-indigo-500
                focus:ring-indigo-500'

        ]) }}

    >

    @error($name)

        <p class="mt-2 text-sm text-red-600">

            {{ $message }}

        </p>

    @enderror

</div>