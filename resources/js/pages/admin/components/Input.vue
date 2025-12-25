<template>
    <div :class="wrapper">
        <label :for="id" class="text-sm font-bold text-gray-600  mb-1.5  block">
            {{ label }}
        </label>

        <input :id="id" :value="value" :type="type" @input="$emit('input', $event.target.value)" @blur="$emit('blur', $event.target.value)"
               class="w-full px-5 py-2 text-gray-700 rounded border border-gray-200"
               :class="[{ 'border-red-600': error },{'bg-gray-200': !disabled}]" :disabled="disabled" :placeholder="placeholder" autocomplete="off"/>
        <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>

    </div>
</template>

<script>

    export default {
        props: {
            value: { type: [String, Number] },
            id: { type: String },
            type: { type: String, default: 'text' },
            placeholder: { type: String, default: '' },
            error: { type: Boolean, default: false },
            message: { type: String, default: null },
            label: { type: String, default: null },
            disabled:{type: Boolean, default:false},
            wrapperClass: { type: String, default: null },
            keyEnter:{type: Function,  default:()=>{}}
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
