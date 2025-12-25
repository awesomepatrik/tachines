<template>
    <svg :width="width" :height="height" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path fill-rule="evenodd" clip-rule="evenodd" d="M16 32C24.8366 32 32 24.8366 32 16C32 7.16344 24.8366 0 16 0C7.16344 0 0 7.16344 0 16C0 24.8366 7.16344 32 16 32Z" fill="white"/>
        <path d="M17.6656 12.3274H18.5785V10.7374C18.421 10.7157 17.8794 10.667 17.2485 10.667C15.9323 10.667 15.0306 11.4949 15.0306 13.0166V14.417H13.5781V16.1945H15.0306V20.667H16.8115V16.1949H18.2052L18.4265 14.4174H16.811V13.1928C16.8115 12.6791 16.9498 12.3274 17.6656 12.3274Z" fill="#043ED6"/>
    </svg>

</template>

<script>
    export default {
        props: {
            width: {
                type: Number,
                default: 6,
            },
            height: {
                type: Number,
                default: 11,
            }
        }
    }
</script>