<template>
    <div @click="open = true" v-click-outside="hide" :class="wrapper">
        <label :for="id" class="text-xs font-bold mb-1.5 block">
            {{ label }}
        </label>
        <div  class="select-cls">
            <input :id="id" :value="searchChanged"
                   @input="search"
                   @focus="focus"
                   :disabled="disabled"
                   autocomplete="off"
                class="transition-color duration-200 ease-in-out border outline-none focus:border-blue-200 focus:ring-blue-200 border-gray-200 cursor-pointer p-2 focus:outline-none w-full"
                :class="{ 'border-red-600': error }"/>

            <div v-if="open && disabled === false" class="absolute w-full border top-full bg-white z-10 overflow-y-auto max-h-64 shadow ">
                <div @click="setValue(option)" v-for="(option,index) in searchResult" :key="index" class="transition duration-150 ease-in-out cursor-pointer hover:bg-blue-800 hover:text-white p-2">
                    {{ option.value }}
                </div>
            </div>
            <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>
        </div>
    </div>
</template>

<script>
import ClickOutside from 'vue-click-outside'

export default {
    props: {
        id: { type: String },
        value: {
            type: [String, Number],
        },
        options: {
            type: Array,
        },
        label: {
            type: String,
        },
        error: {
            type: Boolean,
            default: null,
        },
        message: {
            type: String,
            default: null,
        },
        wrapperClass:{
            type: String,
            default:null
        },
        disabled:{
            type:Boolean,
            default:false
        }
    },
    data(){
        return {
            open: false,
            searchResult: this.options,
            searchValue: '',
            searchStateChanged:false,
            searchInitialValue: this.value
        }
    },
    directives: {
        ClickOutside,
    },
    methods: {
        hide() {
            this.open = false;
            if(this.searchValue !== ''){
                this.searchValue = this.value;
            }else{
                this.searchStateChanged = false;
                this.searchValue = '';
            }
            this.searchResult = this.options;
        },
        setValue(option) {
            this.open = false;
            this.$emit('input', option.value);
            this.$emit('getValue', option.id);
            this.searchValue = option.value;
        },
        search(e){
            this.open = true;
            this.searchValue = e.target.value;
            this.searchStateChanged = true;

            this.getSearchResult();
        },
        focus(e){

            this.open = true;
            this.searchValue = '';
            this.searchStateChanged = true;
            this.getSearchResult();
        },
        getSearchResult(){
            let result = [];
            let that = this;

            if(this.options !== undefined){

                if( this.searchValue === '' ||  this.searchValue.toLowerCase() === 'all')
                    result = this.options;
                else if (this.searchStateChanged === false){
                    result = this.options;
                } else{
                    this.options.forEach(function(item) {
                        if (item.value !== null){
                            let currentChar = item.value.toUpperCase().substr(0,that.searchValue.length);
                            let inputChar = that.searchValue.toUpperCase();

                            if (inputChar === currentChar) {
                                result.push(item)
                            }
                        }
                    });
                }
            }
            this.searchResult = result;
        }
    },
    computed: {
        searchChanged(){
            if(this.disabled) this.searchResult = this.options;

            if(this.searchValue === '' && this.searchStateChanged === false){
                return this.value;
            } else{
                return this.searchValue;
            }
        },
        wrapper() {
            return [
                'field-wrapper',
                this.wrapperClass,
            ]
        }
    }
}
</script>
<style lang='scss'>
    .select-cls {
        @apply w-full relative block
        }
    .select-cls input {
        @apply text-xs px-[0.8rem] py-[1.2rem] text-gray-400
        }
    .select-cls input:focus {
        @apply text-black
        }
    .select-cls textarea {
        @apply text-xs px-[0.8rem] py-[1.2rem] text-gray-400 resize-none
        }
    .select-cls textarea:focus {
        @apply text-black
        }
</style>
