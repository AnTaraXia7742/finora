<div
    x-data="{
        show:false,
        type:'success',
        message:'',

        open(type,message){

            this.type=type;
            this.message=message;
            this.show=true;

            setTimeout(()=>{
                this.show=false;
            },4000);

        }
    }"

    x-init="

        @if(session('success'))

            open(
                'success',
                '{{ session('success') }}'
            )

        @endif

        @if(session('error'))

            open(
                'error',
                '{{ session('error') }}'
            )

        @endif

        @if(session('warning'))

            open(
                'warning',
                '{{ session('warning') }}'
            )

        @endif

        @if(session('info'))

            open(
                'info',
                '{{ session('info') }}'
            )

        @endif

    "

    class="fixed right-6 top-6 z-[999]"
>

    <div

        x-show="show"

        x-transition:enter="transition ease-out duration-300"

        x-transition:enter-start="opacity-0 translate-y-4"

        x-transition:enter-end="opacity-100 translate-y-0"

        x-transition:leave="transition ease-in duration-300"

        x-transition:leave-start="opacity-100"

        x-transition:leave-end="opacity-0"

        class="

            w-96

            overflow-hidden

            rounded-3xl

            border

            border-slate-200

            bg-white

            shadow-2xl

        "

    >

        <div class="flex items-start gap-4 p-6">

            <div
                class="text-3xl"
                x-text="

                    type=='success'
                    ? '✅'

                    : type=='error'
                    ? '❌'

                    : type=='warning'
                    ? '⚠'

                    : 'ℹ'

                "
            >
            </div>

            <div class="flex-1">

                <h3
                    class="font-bold text-slate-800"
                    x-text="

                        type=='success'
                        ? 'Success'

                        : type=='error'
                        ? 'Error'

                        : type=='warning'
                        ? 'Warning'

                        : 'Information'

                    "
                >
                </h3>

                <p
                    class="mt-1 text-sm text-slate-500"
                    x-text="message"
                >
                </p>

            </div>

        </div>

        <div class="h-1 bg-slate-100">

            <div

                class="h-full bg-indigo-500"

                style="animation:toastProgress 4s linear forwards"

            ></div>

        </div>

    </div>

</div>

<style>

@keyframes toastProgress{

from{

width:100%;

}

to{

width:0;

}

}

</style>