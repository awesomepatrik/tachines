<template>
    <div :class="wrapper">
        <label :for="id" class="text-xs font-bold mb-1.5 ">
            {{ label }}
        </label>
        <div class="select-cls">
            <textarea rows="6" @keyup.enter="keyEnter" :id="id" :value="value" :type="type" @input="$emit('input', $event.target.value)" @blur="$emit('blur', $event.target.value)"
                   class="transition-color duration-200 ease-in-out border outline-none focus:border-transparent focus:ring-blue-200 border-gray-200 p-2 focus:outline-none w-full"
                   :class="{ 'border-red-600': error }" :disabled="disabled" :placeholder="placeholder" autocomplete="false"/>
            <span v-if="error" class="block text-red-600 text-xs my-1">{{ message }}</span>

        </div>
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
