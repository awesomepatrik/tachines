<template>
    <div class="relative inline-flex">
        <select
                :id="id"
                v-model="initialValue"
                class="border border-gray-300 rounded-full text-gray-600 h-10 pl-5 pr-10 bg-white hover:border-gray-400 focus:outline-none appearance-none"
                :class="{ 'border-red-600': error }"
                :disabled="disabled"
                @change="setValue($event)"
        >
            <option

                    v-for="(option, index) in options"
                    :key="index"
                    :value="option.id"
            >
                <p class="text-sm tracking-wide">
                    {{ option.text_translation !== null ? option.price + ' / ' + $t(option.text_translation) : option.value }}
                </p>
            </option>
        </select>
        <span v-if="error" class="block text-red-600 text-xs my-1">{{message}}</span>
    </div>
</template>

<script>
    export default {
        name: "RoundedSelectCustom",
        props: {
            id: {type: String},
            value: {
                type: Number,
            },
            options: {
                type: Array,
            },
            advertisement: {
                type: Object,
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
            disabled: {
                type: Boolean,
                default: false,
            },
        },
        data() {
            return{
                initialValue : this.value
            }
        },
        methods: {
            setValue(event) {
                let id = parseInt(event.target.value);
                let option = this.options.find(x => x.id === id);

                // var item = {
                //     packageID: option.id,
                //     userID: this.advertisement.user.id,
                //     adsID: this.advertisement.id,
                //     selected: this.advertisement.selected,
                //     package_duration: option.monthly_duration,
                //     type: 'sel',
                // };
                this.$emit("input", option);
            },
        },
    };
</script>

<style scoped>
</style>