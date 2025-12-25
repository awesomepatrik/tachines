<template>
    <div class="flex justify-between items-center">
        <button-black extra-css="mr-1" :href="readMoreLink">Read more</button-black>
        <button-blue extra-css="ml-1" :href="callLink">Call for a price</button-blue>
    </div>
</template>

<script>

import ButtonBlue from '../Button/ButtonBlue.vue'
import ButtonBlack from '../Button/ButtonBlack.vue'


export default {
    components: { ButtonBlue, ButtonBlack },
    props: {
        callLink: {
            type: String,
        },
        readMoreLink: {
            type: String,
        },
    }
}
</script>
