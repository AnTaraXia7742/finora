<x-app-layout>

    <x-slot name="header">

        <x-ui.page-header
            title="Category Detail"
            subtitle="View category information"
        />

    </x-slot>

    <div class="mx-auto max-w-7xl py-8">

        <div class="grid gap-8 lg:grid-cols-3">

            {{-- Left Side --}}
            <div class="space-y-8 lg:col-span-2">

                <div
                    class="
                        rounded-3xl
                        border
                        border-slate-200
                        bg-white/80
                        p-8
                        shadow-sm
                        backdrop-blur-xl
                    "
                >

                    <div class="flex items-center justify-between">

                        <div>

                            <h2
                                class="
                                    text-3xl
                                    font-black
                                    text-slate-800
                                "
                            >

                                {{ $category->name }}

                            </h2>

                            <p class="mt-2 text-slate-500">

                                {{ $category->description ?: 'No description available.' }}

                            </p>

                        </div>

                        <div
                            class="h-20 w-20 rounded-3xl shadow-lg"
                            style="background: {{ $category->color }}"
                        ></div>

                    </div>

                </div>

                <div
                    class="
                        rounded-3xl
                        border
                        border-slate-200
                        bg-white/80
                        p-8
                        shadow-sm
                        backdrop-blur-xl
                    "
                >

                    <h3
                        class="
                            text-xl
                            font-bold
                            text-slate-800
                        "
                    >

                        Category Information

                    </h3>

                    <div class="mt-8 grid gap-6 md:grid-cols-2">

                        <div>

                            <p class="text-sm text-slate-500">

                                Name

                            </p>

                            <p class="mt-2 font-semibold">

                                {{ $category->name }}

                            </p>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">

                                Type

                            </p>

                            <span
                                class="
                                    mt-2
                                    inline-flex
                                    rounded-full
                                    px-4
                                    py-2
                                    text-sm
                                    font-semibold

                                    @if($category->type=='income')
                                        bg-green-100 text-green-700
                                    @elseif($category->type=='expense')
                                        bg-red-100 text-red-700
                                    @else
                                        bg-blue-100 text-blue-700
                                    @endif
                                "
                            >

                                {{ ucfirst($category->type) }}

                            </span>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">

                                Status

                            </p>

                            <span
                                class="
                                    mt-2
                                    inline-flex
                                    rounded-full
                                    px-4
                                    py-2
                                    text-sm
                                    font-semibold

                                    {{ $category->is_active
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-gray-100 text-gray-600'
                                    }}
                                "
                            >

                                {{ $category->is_active ? 'Active' : 'Inactive' }}

                            </span>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">

                                Created

                            </p>

                            <p class="mt-2">

                                {{ $category->created_at->format('d M Y') }}

                            </p>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">

                                Last Updated

                            </p>

                            <p class="mt-2">

                                {{ $category->updated_at->format('d M Y') }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Right Side --}}
            <div class="space-y-8">

                <div
                    class="
                        rounded-3xl
                        bg-gradient-to-br
                        from-indigo-600
                        to-cyan-500
                        p-8
                        text-white
                        shadow-xl
                    "
                >

                    <p class="text-sm uppercase tracking-widest text-white/70">

                        Category Color

                    </p>

                    <div
                        class="mt-6 h-24 rounded-3xl border-4 border-white"
                        style="background: {{ $category->color }}"
                    ></div>

                    <p class="mt-6 font-mono">

                        {{ $category->color }}

                    </p>

                </div>

                <div
                    class="
                        rounded-3xl
                        border
                        border-slate-200
                        bg-white/80
                        p-8
                        shadow-sm
                        backdrop-blur-xl
                    "
                >

                    <div class="space-y-4">

                        <a
                            href="{{ route('categories.edit',$category) }}"
                            class="
                                flex
                                w-full
                                justify-center
                                rounded-2xl
                                bg-indigo-600
                                px-6
                                py-4
                                font-bold
                                text-white
                                transition
                                hover:bg-indigo-700
                            "
                        >

                            Edit Category

                        </a>

                        <a
                            href="{{ route('categories.index') }}"
                            class="
                                flex
                                w-full
                                justify-center
                                rounded-2xl
                                border
                                border-slate-300
                                px-6
                                py-4
                                font-semibold
                                text-slate-700
                                transition
                                hover:bg-slate-100
                            "
                        >

                            Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>