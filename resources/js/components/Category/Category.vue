<template>

    <div @click="setValue" class="category">
        <div class="category-list">
            <Transport v-if="category.name === 'Transport'" :width="150" :height="80"/>
            <Agriculture v-else-if="category.name === 'Agriculture'" :width="150" :height="80"/>
            <Construction v-else-if="category.name === 'Construction'" :width="150" :height="80"/>
            <Material v-else-if="category.name === 'Material Handling'" :width="150" :height="80"/>
            <Transport v-else="category.name === 'Material Handling'" :width="150" :height="80"/>
            <div v-if="selected" class="edge">
                <EdgeLast :width="15" :height="15"/>
            </div>
        </div>
        <p class="categ-title">{{catName(category.name)}}</p>
    </div>

</template>

<script>
    import Transport from "../Svg/Transport";
    import EdgeLast from "../Svg/EdgeLast";
    import Agriculture from "../Svg/Agriculture";
    import Construction from "../Svg/Construction";
    import Material from "../Svg/Material";

    export default {
        name: "Category",
        components: {Material, Construction, Agriculture, EdgeLast, Transport},
        props: {
            category: {type: Object},
            selected: {type: Boolean, default: false}
        },
        methods: {
            setValue() {
                this.$emit('input', this.category.name);
            },
            catName(cat){
                if(cat === 'Transport'){
                    return this.$t('transport')
                }else if(cat === 'Material Handling'){
                    return this.$t('material_handling');
                }else if(cat === 'Agriculture'){
                    return this.$t('agriculture')
                }else if(cat === 'Construction'){
                    return this.$t('construction')
                }else if(cat === 'Forestry Equipment'){
                    return this.$t('forestry_equipment')
                }else if(cat === 'Diverse'){
                    return this.$t('diverse_other');
                }else{
                    return cat;
                }
            }
        },
    }
</script>

<style scoped lang='scss'>
    .category {
        @apply flex flex-col items-center w-full mx-5
    }
    .category-list {
        @apply relative w-full mx-2 flex justify-center items-center
    }
    .edge {
        @apply absolute -left-0 -bottom-0 text-white
    }
    .categ-title {
        @apply text-base mt-2 mb-5 break-words
    }
</style>

