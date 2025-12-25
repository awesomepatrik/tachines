<template>
    <svg :width="width" :height="height" viewBox="0 0 58 46" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M57 0H47H11H1C0.448 0 0 0.447 0 1V12V23V34V45C0 45.553 0.448 46 1 46H11H47H57C57.552 46 58 45.553 58 45V34V23V12V1C58 0.447 57.552 0 57 0ZM56 22H48V13H56V22ZM46 12V22H12V12V2H46V12ZM10 22H2V13H10V22ZM2 24H10V33H2V24ZM12 34V24H46V34V44H12V34ZM48 24H56V33H48V24ZM56 2V11H48V2H56ZM2 2H10V11H2V2ZM2 44V35H10V44H2ZM56 44H48V35H56V44Z" fill="#6CC1FF"/>
        <path d="M38 23L20 12V34L38 23Z" fill="white" stroke="#043ED6" stroke-width="1.5"/>
    </svg>
</template>

<script>
    export default {
        props: {
            width: {
                type: Number,
                default: 58,
            },
            height: {
                type: Number,
                default: 46,
            }
        }
    }
</script>