<template>
    <div class="w-full bg-gray-200">
        <div class="transition duration-150 ease-in-out bg-blue-700 text-xs leading-none py-3 text-left text-white" :style="`width: ${progress}%`">
            <span class="block ml-5 font-bold">
                {{ progress }}%
            </span>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            progress: {
                type: Number,
                default: 15,
            }
        }
    }
</script>