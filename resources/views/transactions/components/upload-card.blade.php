<div
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        backdrop-blur-xl
        p-8
        shadow-sm
    ">

    <h2
        class="
            text-xl
            font-bold
            text-slate-800
        ">

        Attachment

    </h2>

    <p
        class="
            mt-2
            text-sm
            text-slate-500
        ">

        Upload receipt, invoice, or supporting document.

    </p>

    <label
        for="attachment"
        class="
            mt-8
            flex
            cursor-pointer
            flex-col
            items-center
            justify-center
            rounded-3xl
            border-2
            border-dashed
            border-slate-300
            bg-slate-50
            px-6
            py-12
            transition-all
            duration-300
            hover:border-indigo-500
            hover:bg-indigo-50
        ">

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-14 w-14 text-indigo-500"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>

        </svg>

        <span
            class="
                mt-5
                font-semibold
                text-slate-700
            ">

            Click to Upload

        </span>

        <span
            class="
                mt-2
                text-sm
                text-slate-500
            ">

            PNG, JPG, JPEG, PDF

        </span>

        <span
            class="
                text-xs
                text-slate-400
            ">

            Maximum 2 MB

        </span>

    </label>

    <input
        id="attachment"
        type="file"
        name="attachment"
        class="hidden">

    <div
        id="selectedFile"
        class="
            mt-6
            hidden
            rounded-2xl
            bg-indigo-50
            p-4
        ">

        <p
            class="
                text-sm
                font-semibold
                text-indigo-700
            ">

            Selected File

        </p>

        <p
            id="selectedFileName"
            class="
                mt-2
                text-sm
                text-slate-600
            ">

        </p>

    </div>

</div>