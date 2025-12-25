<template>
    <div :class="wrapper" >

        <div class="block relative">

            <div class="flex flex-col justify-end items-end  w-full">
                <label for="txtKeyword" class="text-xs text-gray-700 font-bold mb-1.5 w-full lg:w-1/2">
                    Filter
                </label>
                <input @click="open = true"
                       id="txtKeyword"
                       v-model="searchValue"
                       :disabled="disabled"
                       autocomplete="off"
                       class="flex justify-end w-full lg:w-1/2 rounded-lg px-5 py-2 text-gray-700 transition-color duration-200 ease-in-out border outline-none focus:border-blue-200 focus:ring-blue-200 border-gray-200 cursor-pointer p-2 focus:outline-none"
                       placeholder="Search Keyword"
                />


            </div>


            <div v-if="open" class="absolute w-full  bg-white z-10 shadow mt-1 rounded-bl-lg rounded-br-lg p-3" >

                <div class="grid grid-cols-1 items-center">
                    <div class="col-span-1" v-for="(item,index) in filterFields" :key="index">
                        <template v-if="item.type === 'select' && item.name !== 'category_id'">
                            <Select
                                    :id="'field-' + index"
                                    v-model="item.value"
                                    :options="item.options"
                                    :label="item.label"
                                    wrapper-class="mb-3"
                            />
                        </template>

                        <template v-if="item.type === 'text' && item.name !== 'category_id'">
                            <Input
                                    :id="'field-' + index"
                                    type="text"
                                    :label="item.label"
                                    wrapper-class="mb-3"
                                    v-model="item.value"
                            />

                        </template>

                        <template v-else-if="item.name === 'category_id'">
                            <Select
                                    :id="'field-category-' + index"
                                    v-model="item.value"
                                    :options="item.options"
                                    :label="item.label"
                                    wrapper-class="mb-3"
                                    @input="setValueCategory"
                            />
                        </template>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 items-center">
                    <div class="col-span-1">
                        <label for="ddlSort" class="text-sm text-gray-700 font-bold mb-1.5 block">
                            Sort
                        </label>
                        <select id="ddlSort" v-model="sortValue"
                                class="bg-gray-200 border border-gray-200 text-gray-700 h-10 pl-5 pr-10 bg-white hover:border-gray-400 focus:outline-none appearance-none w-full">
                            <option v-for="(item,index) in sortFields" :key="index" :value="item.value">
                                {{item.text}}
                            </option>
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label for="ddlSortType" class="text-xs text-gray-700  font-bold mb-1.5 block">
                            Order
                        </label>
                        <select id="ddlSortType" v-model="sortOrder"
                                class="bg-gray-200 border border-gray-300 text-gray-700 h-10 pl-5 pr-10 bg-white hover:border-gray-400 focus:outline-none appearance-none w-full">
                            <option value="asc">Ascending</option>
                            <option value="desc">Descending</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-row  justify-end w-full">
                    <button-red :handle-click="closeFilter" extra-css="mt-3 ml-3">Close</button-red>
                    <button-blue :handle-click="setValueFields" extra-css="mt-3 ml-3">Filter</button-blue>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ClickOutside from 'vue-click-outside'
    import ButtonBlue from "../../../../components/Button/ButtonBlue";
    import Select from "../Select";
    import Input from "../Input";
    import ButtonRed from "../../../../components/Button/ButtonRed";


    export default {
        components: {Input, ButtonRed, Select, ButtonBlue},
        props: {
            id: {type: String},
            value: {
                type: String,
            },
            filterFields: {
                type: Array,
            },
            sortFields: {
                type: Array
            },
            wrapperClass: {
                type: String,
                default: null
            },
            disabled: {
                type: Boolean,
                default: false
            }
        },
        data() {
            return {
                open: false,
                sortValue: this.sortFields[0].value,
                sortOrder: 'asc',
                searchValue: this.value,
                filters: this.filterFields,
            }
        },
        directives: {
            ClickOutside,
        },
        methods: {
            setValue() {
                let result = {};
                result.search = this.searchValue;
                result.sortValue = this.sortValue;
                result.sortOrder = this.sortOrder;

                this.filterFields.forEach(function (item) {

                    if (item.value.trim() !== "") {
                        if (item.type === 'select') {
                            let id = item.options.find(x => x.value === item.value).id;
                            result[item.name] = id;
                        } else {
                            result[item.name] = item.value;
                        }
                    } else {
                        result[item.name] = "";
                    }
                });
                return result;
            },

            setValueFields() {
                this.open = false;
                const result = this.setValue();
                this.$emit('input', result);

            },
            setValueCategory() {
                const result = this.setValue();
                this.$emit('inputCategory', result);
            },
            closeFilter() {
                this.open = false;
            }

        },
        computed: {
            wrapper() {
                return [
                    'field-wrapper',
                    this.wrapperClass,
                ]
            }
        }
    }
</script>
