<template>
    <div @click="open = true" v-click-outside="hide" :class="wrapper">
        <label :for="id" class="text-xs font-bold mb-1.5 block">
            {{ label }}
        </label>
        <div  class="select-cls">
            <div class="flex inline-block border border-gray-200 "
                 :class="{ 'border-red-600': error }">
                <img class="object-contain ml-2" :src="'https://www.countryflags.io/' + countryCode +'/flat/32.png'"/>
                <input :id="id" :value="searchChanged"
                       @input="search"
                       @focus="focus"
                       :disabled="disabled"
                       autocomplete="off"
                       class="transition-color duration-200 ease-in-out outline-none focus:border-blue-200 focus:ring-blue-200 cursor-pointer p-2 focus:outline-none w-full"
                       />
            </div>


            <div v-if="open && disabled === false" class="absolute w-full border top-full bg-white z-10 overflow-y-auto max-h-64 shadow ">
                <div @click="setValue(option)" v-for="(option,index) in searchResult" :key="index" class="text-sm transition duration-150 ease-in-out cursor-pointer hover:bg-blue-800 hover:text-white p-2">
                    {{ option.name }}
                </div>
            </div>
            <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>
        </div>
    </div>
</template>

<script>
    import ClickOutside from 'vue-click-outside'
    import * as code from '../../constants/countryphonecodes'

    export default {
        props: {
            id: { type: String },
            value: {
                type: String,
                default: '+45'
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
                options: code.phonecodes,
                open: false,
                searchResult: this.options,
                searchValue: '',
                searchStateChanged:false,
                searchInitialValue: this.value,
                countryCode:'DK'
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
                this.$emit('onSelect', option.dial_code);
                this.searchValue = option.dial_code;
                this.countryCode = option.code;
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
                            if (item.name !== null){
                                let currentChar = item.name.toUpperCase().substr(0,that.searchValue.length);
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
                console.log(this.searchValue, this.searchStateChanged);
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