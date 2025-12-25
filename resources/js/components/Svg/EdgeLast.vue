<template>
    <svg :width="width" :height="height" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M7.1562 0H15.5996V8.39623H15.5524L8.99583 15V6.5566H0.599609L7.1562 0Z" fill="#043ED6"/>
    </svg>
</template>

<script>
    export default {
        props: {
            width: {
                type: Number,
                default: 30,
            },
            height: {
                type: Number,
                default: 30,
            }
        }
    }
</script>