<template>
    <div class="main-modal fixed w-full inset-0 z-50 overflow-hidden flex justify-center items-center animated fadeIn faster"
         style="background: rgba(0,0,0,.7);">
        <div class="modal-container">
            <div class="modal-content py-4 text-left px-6">
                <!--Title-->
                <div class="flex justify-between items-center pb-3">
                    <p class="md:text-2xl font-bold text-gray-500 font-headline">Please Enter Security Password</p>
                </div>
                <!--Body-->
                <div class="md:my-5 my-2 md:mx-5 flex justify-center">
                    <form @submit.prevent="checkPassword" id="add_caretaker_form" class="w-full">
                        <div class="">
                            <div class="">
                                <input type="password" v-model="password" id="password" autocomplete="off"
                                       class="h-3 p-6 w-full border-2 border-gray-300 rounded-md"
                                       placeholder="Enter a password">
                                <span class="text-xs text-red-600">{{error}}</span>
                            </div>
                        </div>
                    </form>
                </div>
                <!--Footer-->
                <div class="flex justify-end pt-2 space-x-14">
                    <button type="button" class="px-4 bg-blue-500 p-3 md:ml-3 rounded-lg text-white hover:bg-teal-400 md:text-base text-xs md:w-auto w-full" @click.prevent="checkPassword">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>


    export default {
        name: "PasswordModal",

        data() {
            return {
                all_modals: ['main-modal'],
                password:'',
                error:''
            }
        },
        mounted() {
            this.all_modals.forEach((modal) => {
                const modalSelected = document.querySelector('.' + modal);
                modalSelected.classList.remove('fadeIn');
                modalSelected.classList.add('fadeOut');
                modalSelected.style.display = 'none';
            });
            if(this.$store.state.global.password != 'S3cur3me2021') this.openModal('main-modal')
        },
        methods: {

            modalClose(modal) {
                const modalToClose = document.querySelector('.' + modal);
                modalToClose.classList.remove('fadeIn');
                modalToClose.classList.add('fadeOut');
                setTimeout(() => {
                    modalToClose.style.display = 'none';
                }, 500);
            },
            openModal(modal) {
                const modalToOpen = document.querySelector('.' + modal);
                modalToOpen.classList.remove('fadeOut');
                modalToOpen.classList.add('fadeIn');
                modalToOpen.style.display = 'flex';
            },
            checkPassword(){
                if(
                    this.password === 'S3cur3me2021'
                ){
                    this.$store.dispatch('global/setPassword',this.password);
                    this.modalClose('main-modal');
                }else{
                    this.error='Invalid Password';
                }
            }
        }
    }
</script>

<style scoped lang='scss'>
    .animated {
        -webkit-animation-duration: 1s;
        animation-duration: 1s;
        -webkit-animation-fill-mode: both;
        animation-fill-mode: both;
    }

    .animated.faster {
        -webkit-animation-duration: 500ms;
        animation-duration: 500ms;
    }

    .fadeIn {
        -webkit-animation-name: fadeIn;
        animation-name: fadeIn;
    }

    .fadeOut {
        -webkit-animation-name: fadeOut;
        animation-name: fadeOut;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
        }

        to {
            opacity: 0;
        }
    }

    .modal-container {
        @apply border border-blue-500 shadow-lg bg-white md:mx-auto mx-3 md:w-[35rem] rounded-xl shadow-lg z-50 overflow-y-auto
    }
</style>