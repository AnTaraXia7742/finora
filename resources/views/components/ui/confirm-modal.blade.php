<div
    x-data="confirmModal()"
    x-on:open-confirm.window="open($event.detail)"
>

    <div

        x-show="show"

        x-transition.opacity

        class="fixed inset-0 z-[999]"

    >

        {{-- Overlay --}}
        <div

            class="absolute inset-0 bg-black/40 backdrop-blur-sm"

            @click="close"

        ></div>

        {{-- Modal --}}
        <div
            class="
                flex
                min-h-screen
                items-center
                justify-center
                p-6
            "
        >

            <div

                x-show="show"

                x-transition.scale

                class="
                    w-full
                    max-w-md
                    overflow-hidden
                    rounded-3xl
                    bg-white
                    shadow-2xl
                "

            >

                <div class="p-8">

                    <div class="text-center">

                        <div
                            class="
                                mx-auto
                                flex
                                h-20
                                w-20
                                items-center
                                justify-center
                                rounded-full
                                bg-red-100
                                text-4xl
                            "
                        >

                            🗑

                        </div>

                        <h2
                            class="
                                mt-6
                                text-2xl
                                font-bold
                                text-slate-800
                            "
                            x-text="title"
                        ></h2>

                        <p
                            class="
                                mt-3
                                text-slate-500
                            "
                            x-text="message"
                        ></p>

                    </div>

                    <div
                        class="
                            mt-8
                            flex
                            gap-4
                        "
                    >

                        <button

                            @click="close"

                            class="
                                flex-1
                                rounded-2xl
                                border
                                border-slate-300
                                py-3
                                font-semibold
                                transition
                                hover:bg-slate-100
                            "

                        >

                            Cancel

                        </button>

                        <button

                            @click="submit"

                            class="
                                flex-1
                                rounded-2xl
                                bg-red-600
                                py-3
                                font-semibold
                                text-white
                                transition
                                hover:bg-red-700
                            "

                        >

                            Delete

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function confirmModal(){

    return{

        show:false,

        form:null,

        title:'',

        message:'',

        open(data){

            this.show=true;

            this.form=data.form;

            this.title=data.title;

            this.message=data.message;

        },

        close(){

            this.show=false;

        },

        submit(){

            this.form.submit();

        }

    }

}

</script>