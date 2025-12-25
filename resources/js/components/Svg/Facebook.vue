<template>
    <svg :width="width" :height="height" viewBox="0 0 6 11" fill="white" xmlns="http://www.w3.org/2000/svg">
        <path d="M4.66563 2.32741H5.57854V0.737409C5.42104 0.715742 4.87938 0.666992 4.24854 0.666992C2.93229 0.666992 2.03063 1.49491 2.03063 3.01658V4.41699H0.578125V6.19449H2.03063V10.667H3.81146V6.19491H5.20521L5.42646 4.41741H3.81104V3.19283C3.81146 2.67908 3.94979 2.32741 4.66563 2.32741Z" />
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