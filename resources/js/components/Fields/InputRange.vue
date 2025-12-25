<template>
    <div @click="open = true" v-click-outside="hide" :class="wrapper">
        <label :for="id" class="text-xs font-bold mb-1.5 block">
            {{ label }}
        </label>
        <div  class="select-cls">
            <input :id="'read-only-'+id"
                :value="getValueNumber"
                class="transition-color duration-200 ease-in-out border outline-none focus:border-blue-200 focus:ring-blue-200 border-gray-200 p-2 focus:outline-none w-full"
                readonly='true'
                @click="handleClick"
                v-show="readOnly.clicked === false"
            />
            <input :id="id" :value="searchChanged"
                    v-show="readOnly.clicked === true"
                    ref="select"
                   @input="search"
                   @focus="focus"
                   @blur="lostFocus"
                   :disabled="disabled"
                   autocomplete="off"
                class="transition-color duration-200 ease-in-out border outline-none focus:border-blue-200 focus:ring-blue-200 border-gray-200 p-2 focus:outline-none w-full"
                :class="{ 'border-red-600': error }"/>

            <div v-if="open" class="absolute w-full border top-full bg-white z-10 overflow-y-auto max-h-64 shadow ">
                <div @click="setValue(option)" v-for="(option,index) in searchResult" :key="index" class="transition duration-150 ease-in-out cursor-pointer hover:bg-blue-800 hover:text-white p-2">
                    {{ numberWithCommas(option.value) }}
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
        rangeStart: {
            type: Number,
            required: true,
        },
        rangeEnd: {
            type: Number,
            required: true,
        },
        rangeDivideBy: {
            type: Number,
            required: true,
        },
        rangeReverse: {
            type: Boolean,
            default: true,
        },
        rangeFormat: {
            type: String,
            default: '$1.$2'
        },
        value: {
            type: [ String , Number ],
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
        },
    },
    data(){
        return {
            open: false,
            searchResult: this.totalOptions,
            searchValue: '',
            searchStateChanged:false,
            searchInitialValue: this.value,
            readOnly: {
                clicked:false,
            }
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

            this.readOnly.clicked = false
        },
        setValue(option) {
            let val = option.value.toString()
            val = val.replace(/\D/g,'')
            this.open = false;
            this.$emit('input', val);
            this.searchValue = val;
            this.readOnly.clicked = false
        },
        search(e){
            let val = e.target.value.toString()
            this.open = true;
            this.searchValue = val;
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

            if( this.searchValue === '' )
                result = this.totalOptions;
            else if (this.searchStateChanged === false){
                result = this.totalOptions;
            } else{
                this.totalOptions.forEach(function(item) {

                    if (item.value !== null){

                        let currentChar = item.value.toString().substr(0,that.searchValue.length);
                        let inputChar = that.searchValue;
                        if (inputChar === currentChar) {
                            result.push(item)
                        }
                    }
                });
            }

            this.searchResult = result;
        },
        handleClick() {
            this.readOnly.clicked = true
            setTimeout(() => {
                this.$refs.select.focus()
            })
        },
        lostFocus() {
            // let val = this.$refs.select.value.toString()
            // val = val.replace(/\D/g,'')
            // this.$emit('input', val);
            // this.setValue(this.$refs.select.value)
            this.readOnly.clicked = false
        },
        numberWithCommas(x) {
            x = x.toString();
            var pattern = /(-?\d+)(\d{3})/;
            while (pattern.test(x))
                // x = x.replace(pattern, "$1,$2");
                x = x.replace(pattern, this.rangeFormat);
            return x;
        }
    },
    computed: {
        searchChanged(){

            if(this.disabled) this.searchResult = this.options;

            if(this.searchValue === '' && this.searchStateChanged === false){
                return this.value.toString().replace(/\D/g,'');
            } else{
                return this.searchValue.toString().replace(/\D/g,'');
            }
        },
        wrapper() {
            return [
                'field-wrapper',
                this.wrapperClass,
            ]
        },
        totalOptions() {
            let arr = []
            arr.push(
                {
                    value: 0
                },
                {
                    value: this.rangeStart * 0.5
                }
            );

            for(let i=1;i<=this.rangeDivideBy;i++) {
                arr.push({
                    value: (this.rangeStart * i)
                })
            }

            return this.rangeReverse ? arr.reverse() : arr;
        },
        getValueNumber() {
            return this.numberWithCommas(this.value)

        }
    }
}
</script>

<style lang="scss" scoped>
.field-wrapper {
    @apply border-none #{!important}
}
</style>