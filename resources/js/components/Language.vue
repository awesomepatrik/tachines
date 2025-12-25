<template>
    <div class="language ml-3 relative">
        <button @click="open = !open" class="flex items-center focus:outline-none p-2">
            <img class="rounded-full w-4 block mr-2" :src="selectedLanguage.url">
            <span class="text-xs">{{ selectedLanguage.name }}</span>
        </button>
        <div v-show="open" class="transition duration-300 ease-in-out absolute top-full p-2 shadow bg-white right-0 w-64 rounded z-20">
            <ul>
                <li v-for="(option, key) in options" :key="key">
                    <button @click="changeLanguage(option)" class="transition duration-300 ease-in-out flex w-full item-center p-2 hover:bg-gray-100 focus:outline-none">
                        <img class="rounded-full w-4 block mr-2" :src="`https://hatscripts.github.io/circle-flags/flags/${option.iso_2_code}.svg`">
                        <span class="text-xs text-gray-700">{{ option.name }}</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>

export default {
    data: () => ({
        open: false,
        selected: 'dk',
        options: [
            {
                iso_2_code: 'dk',
                name: 'Denmark',
            },
            {
                iso_2_code: 'us',
                name: 'US English',
            },
        ],
    }),
    computed: {
        selectedLanguage() {
            return {
                url: `https://hatscripts.github.io/circle-flags/flags/${this.selected}.svg`,
                name: this.options.find(($option) => {
                    return $option.iso_2_code === this.selected
                }).name,
            }
        }
    },
    methods: {
        changeLanguage(option) {
            this.selected = option.iso_2_code
            this.open = false
        } 
    }
}

</script>
