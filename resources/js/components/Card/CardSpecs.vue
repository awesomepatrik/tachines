<template>
    <div class="card-specs" v-if="!hide">
        <div class="label">
            {{ label }}
        </div>
        <div v-if="href" class="value">
            <a :href="href" :target="target">
                {{ value }}
            </a>
        </div>
        <div v-else-if="handleClick" @click.prevent="handleClick" class="value-2">
            {{ value }}
        </div>
        <div v-else :class="cssClassValue">
            {{ value }}
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            href: {
                type: String,
                default: null,
            },
            handleClick: {
                type: Function,
                default: () => {
                },
            },
            target: {
                type: String,
                default: null,
            },
            label: {
                type: String,
                default: null,
            },
            value: {
                type: String,
                default: null,
            },
            extraCssValue: {
                type: String,
                default: "",
            },
            hide: {
                type: Boolean,
                default: false
            }
        },
        computed: {
            cssClassValue() {
                return ["css-value", this.extraCssValue];
            },
        },
    };
</script>

<style lang='scss' scoped>
    .card-specs {
        @apply grid grid-cols-12 mb-1 pt-1 gap-4
        }

    .label {
        @apply col-span-3 text-gray-300 text-xs font-bold
        }

    .value {
        @apply col-span-9 text-xs text-blue-light font-bold
        }

    .css-value {
        @apply text-xs text-blue-light font-bold
        }

    .value-2 {
        @apply col-span-9 text-xs text-blue-light font-bold
        }
</style>
