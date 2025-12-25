<template>
    <div class="relative inline-flex">
        <select :id="id" v-model="value" class="border border-gray-300 rounded-full text-gray-600 h-10 pl-5 pr-10 bg-white hover:border-gray-400 focus:outline-none appearance-none" :class="{ 'border-red-600': error }"
                :disabled="disabled">
            <option @click="setValue(option)" v-for="(option,index) in options" :key="index" :value="option.id">{{option.value}}</option>
        </select>
        <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>
    </div>
</template>

<script>
    export default {
        name: "RoundedSelect",
        props:{
            id: { type: String },
            value: {
                type: Number,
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
            disabled:{
                type:Boolean,
                default:false
            }
        },
        methods: {
            setValue(option) {
                this.$emit('input', option.id);
            },
        }
    }
</script>

<style scoped>

</style>