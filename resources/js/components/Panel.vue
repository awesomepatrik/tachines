<template>
    <div :class="wrapper">
        <span class="flex items-center mb-3">
            <svg class="svg-inline--fa fa-list fa-w-16 mr-3" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="list" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M80 368H16a16 16 0 0 0-16 16v64a16 16 0 0 0 16 16h64a16 16 0 0 0 16-16v-64a16 16 0 0 0-16-16zm0-320H16A16 16 0 0 0 0 64v64a16 16 0 0 0 16 16h64a16 16 0 0 0 16-16V64a16 16 0 0 0-16-16zm0 160H16a16 16 0 0 0-16 16v64a16 16 0 0 0 16 16h64a16 16 0 0 0 16-16v-64a16 16 0 0 0-16-16zm416 176H176a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h320a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16zm0-320H176a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h320a16 16 0 0 0 16-16V80a16 16 0 0 0-16-16zm0 160H176a16 16 0 0 0-16 16v32a16 16 0 0 0 16 16h320a16 16 0 0 0 16-16v-32a16 16 0 0 0-16-16z"></path></svg><!-- <i class="fas fa-list mr-3"></i> -->
            {{title}}
        </span>
        <div class="flex-1 h-full bg-white w-full pr-0 lg:pr-2 shadow-xl rounded-lg">
            <div :class="content">
                <slot/>
            </div>
        </div>
    </div>

</template>

<script>
    export default {
        name: "Panel",
        props:{
            title:{
                type: String,
                default: ''
            },
            wrapperClass:{
                type: String,
                default:''
            },
            contentClass:{
                type: String,
                default:''
            },
            titleClass:{
                type: String,
                default:''
            }
        },
        computed:{
            wrapper(){
                return [
                    'leading-loose',
                    this.wrapperClass
                ]
            },
            content(){
                return [
                    'p-6 lg:p-10',
                    this.contentClass
                ]
            },
            title1(){
                return [
                    'text-2xl font-bold tracking-wide mb-3 flex',
                    this.titleClass
                ]
            }
        }
    }
</script>

<style scoped>

</style>