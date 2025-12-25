<template>
    <svg :width="width" :height="height" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M11.5567 0L13.3179 1.76127L5.07918 10L0 4.92093L1.76122 3.15966L5.07918 6.47751L11.5567 0Z" fill="white"/>
    </svg>
</template>

<script>
    export default {
        props: {
            width: {
                type: Number,
                default: 10,
            },
            height: {
                type: Number,
                default: 10,
            }
        }
    }
</script>
