<template>
    <div @click="open = true" v-click-outside="hide" :class="wrapper">
        <label :for="id" class="text-xs font-bold mb-1.5 block">
            {{ label }}
        </label>
        <div class="select-cls">
            <input :id="id" :value="searchChanged"
                   @input="search"
                   @focus="focus"
                   :disabled="disabled"
                class="transition-color duration-200 ease-in-out border outline-none focus:border-blue-200 focus:ring-blue-200 border-gray-200 p-2 focus:outline-none w-full"
                :class="{ 'border-red-600': error }"/>

            <div v-if="open" class="absolute w-full border top-full bg-white z-10 overflow-y-auto max-h-64 shadow ">
                <div @click="setValue(option)" v-for="option in searchResult" :key="" class="transition duration-150 ease-in-out cursor-pointer hover:bg-blue-800 hover:text-white p-2">
                    {{ optionValue(option) }}
                </div>
            </div>
            <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>
        </div>
    </div>
</template>

<script>
import ClickOutside from 'vue-click-outside'

export default {
    directives: {
        ClickOutside,
    },
    props: {
        id: { type: String },
        value: {
            type: String,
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
            searchInitialValue: this.value,
            children: null
        }
    },
    methods: {
        hide() {
            if(this.children !== null){
                this.searchResult = this.children;
                this.children = null;
                return false;
            }

            this.open = false;
            this.children = null;
            if(this.searchValue !== ''){
                this.searchValue = this.value;
            }else{
                this.searchStateChanged = false;
                this.searchValue = '';
            }
            this.searchResult = this.options;
        },
        setValue(option) {
            let result = {
                parent:false,
                value:option.value
            };
            if(option.children_recursive.length > 0){
                this.searchResult = option.children_recursive;
                this.children = option.children_recursive;
                result.parent = true;
            }else{
                this.open = false;
            }
            this.$emit('input', result);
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
            this.searchValue = e.target.value;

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
                    this.options.forEach(function(item){
                        if(item.value.toLowerCase().includes(that.searchValue.toLowerCase())){
                            result.push(item)
                        }
                    });
                }
            }
            this.searchResult = result;
        },
        optionValue(option){
            if(option.children_recursive.length > 0){
                return option.value + ' (' + option.children_recursive.length + ')'
            }else{
                return option.value;
            }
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