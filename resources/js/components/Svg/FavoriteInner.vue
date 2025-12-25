<template>
    <div class="rounded-full border p-1 border-gray-100 shadow-lg">
        <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-6 w-6"
                :width="width" :height="height"
                viewBox="0 0 20 20"
                fill="currentColor"
        >
            <path
                    fill-rule="evenodd"
                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                    clip-rule="evenodd"
            />
        </svg>
    </div>

</template>

<script>
    export default {
        name: "FavoriteInner",
        props: {
            height: {
                type: Number,
                default: 50
            },
            width: {
                type: Number,
                default: 50
            }
        }
    }
</script>

<style scoped>

</style>