<template>
    <div class="w-full">
        <Embeder v-if="url" css="w-full" :src="url" />
        <div v-else class="cursor-pointer border-2 border-dashed border-gray-200 h-64 flex justify-center items-center">
            
            <div class="flex flex-col items-center">
                <VideoPlayer />
                <p class="py-5 text-gray-400 text-sm text-center">Allowed links: Youtube, Video, DailyMotion</p>
            </div>
        </div>
    </div>
</template>

<script>
import VideoPlayer from '../Svg/VideoPlayer.vue'
import Embeder from './Embed.vue'

export default {
    props: {
        url: {
            type: String,
            default: null,
        },
    },
    components: {
        VideoPlayer,
        Embeder,
    },
}
</script>