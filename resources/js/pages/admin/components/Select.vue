<template>
    <div @click="open = true" v-click-outside="hide" :class="wrapper">
        <label :for="id" class="text-sm font-bold text-gray-600  mb-1.5 block">
            {{ label }}
        </label>
        <div class="flex relative w-full block">
            <input :id="id" :value="searchChanged"
                   @input="search"
                   @focus="focus"
                   :disabled="disabled"
                   autocomplete="off"
                   class="w-full px-5 py-2 text-gray-700  rounded border border-gray-200"
                   :class="[{ 'border-red-600': error }, {'bg-gray-200' : !disabled}, {'bg-white' : disabled}]"/>

            <div v-if="open && !disabled" class="absolute rounded w-full border top-full bg-white z-10 overflow-y-auto max-h-64 shadow ">
                <div @click="setValue(option)" v-for="(option,index) in searchResult" :key="index" class="transition duration-150 ease-in-out cursor-pointer hover:bg-blue-800 hover:text-white px-5 py-1 ">
                    {{ option.value }}
                </div>
            </div>
        </div>

        <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>

    </div>
</template>

<script>
    import ClickOutside from 'vue-click-outside'

    export default {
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
                                if (item.value.toLowerCase().includes(that.searchValue.toLowerCase())) {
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

                if( this.searchStateChanged === false){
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
