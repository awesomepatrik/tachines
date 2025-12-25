<template>
    <card-wrapper>

        <div class="cursor-pointer">
            <!-- <div class="flex relative w-100 z-0" @click.prevent="setSlug">
              <card-thumb
                extraCssClass="object-contain md:object-scale-down h-full w-full ad-thumb"
                :src="advertisement.images.length > 0 ? advertisement.images[0].image_url : ''"/>
            </div> -->
            <card-thumb-ratio
                    @click="setSlug"
                    :w='358'
                    :h='239'
                    :src="advertisement.image_preview"
            >

                <template v-if="advertisement.image_preview === ''">
                    <no-picture/>
                </template>


                <div v-if="user != null" class="flex flex-col h-full mr-10 ">
                    <div v-if="advertisement.fav === 2" class="flex items-end justify-start h-full">
                        <span v-on:click.stop="setFav" class="border-0 btn btn-blue bg-blue-700 text-black font-bold font-headline focus:outline-none focus:opacity-70 p-3">
                              <svg
                                      xmlns="http://www.w3.org/2000/svg"
                                      class="h-4 w-4"
                                      viewBox="0 0 20 20"
                                      fill="currentColor"
                              >
                                <path
                                        fill-rule="evenodd"
                                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                        clip-rule="evenodd"
                                />
                              </svg>
                        </span>
                    </div>
                    <div v-else-if="advertisement.fav === 1" class="flex items-end justify-start h-full">
                        <span  v-on:click.stop="setFav" class="border-0 btn btn-blue bg-blue-700 text-white font-bold font-headline focus:outline-none focus:opacity-70 p-3">
                              <svg
                                      xmlns="http://www.w3.org/2000/svg"
                                      class="h-4 w-4"
                                      fill="white"
                                      viewBox="0 0 24 24"
                                      stroke="currentColor"
                              >
                                <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                                />
                              </svg>
                        </span>
                    </div>

                </div>
            </card-thumb-ratio>
        </div>
        <card-body defaultCss="adcard-body">
            <a :href="adUrl"
               class="adcard-title"
            >
                {{title}}
            </a>
            <card-specs :label="$t('refnr_from_card')+'.:'" :value="advertisement.refnr" v-if="advertisement.refnr"/>
            <card-specs :label="$t('year_from_card')+':'" :value="advertisement.year" v-if="advertisement.year"/>
            <card-specs :label="$t('mileage_from_card')+':'" :value="advertisement.mileage + ' km'" v-if="advertisement.mileage"/>

            <template v-if="advertisement.subcategory">
                <card-specs :label="$t('structure_per_card')+':'" :value="advertisement.subcategory.name" v-if="advertisement.subcategory.name !== ''"/>
            </template>

            <card-specs label="Aksel:" :value="advertisement.aksel" v-if="advertisement.aksel"/>
            <card-specs
                    extraCssValue="overflow-hidden h-12"
                    :label="$t('location')+':'"
                    :value="address"
            />
        </card-body>

        <card-footer defaultCss="adcard-btns">
            <button-black
                    v-bind:handle-click="setSlug"
                    class="adcard-btn leading-[0.9rem] w-full font-medium text-[0.95rem] md:my-0 md:mr-[0.38rem]"
                    size="false"
                    padding=""
            >{{$t('read_more')}}
            </button-black
            >
            <div class="md:hidden mb-3"></div>
            <button-blue
                    v-bind:handle-click="setSlug"
                    class="adcard-btn leading-[0.9rem] w-full font-medium text-[0.95rem] md:my-0 md:ml-[0.38rem]"
                    size="false"
                    padding=""
            >{{ getPrice(advertisement) }}
            </button-blue
            >
        </card-footer>
    </card-wrapper>
</template>

<script>
    import CardWrapper from "./CardWrapper";
    import CardThumb from "./CardThumb";
    import CardBody from "./CardBody";
    import CardSpecs from "./CardSpecs";
    import CardFooter from "./CardFooter";
    import ButtonBlack from "../Button/ButtonBlack";
    import ButtonBlue from "../Button/ButtonBlue";
    import {mapGetters} from "vuex";
    import CardThumbRatio from "./CardThumbRatio";
    import NoPicture from "../NoPicture";

    export default {
        name: "AdvertisementCard",
        components: {
            NoPicture,
            CardThumbRatio,
            ButtonBlue,
            ButtonBlack,
            CardSpecs,
            CardBody,
            CardThumb,
            CardWrapper,
            CardFooter,
        },
        props: {
            advertisement: {type: Object},
        },
        computed: {
            ...mapGetters({
                user: "auth/user",
            }),
            title(){
                let title = ''
                if(this.advertisement.brand == null)
                    title = this.advertisement.model;
                else
                    title = this.advertisement.brand.name + ' ' + this.advertisement.model;

                return title;
            },
            address(){

                if(this.advertisement.location !== null){
                    return this.advertisement.location
                }

                if(this.advertisement.user !== null ){
                    if(this.advertisement.user.country !== null){
                        if(this.advertisement.user.address !== null && this.advertisement.user.country.name !== null)
                            return  this.advertisement.user.address + ', ' + this.advertisement.user.country.name;
                        else if(this.advertisement.user.address === null && this.advertisement.user.country.name !== null)
                            return  this.advertisement.user.country.name;
                        else if(this.advertisement.user.address !== null && this.advertisement.user.country.name === null)
                            return  this.advertisement.user.country.address;
                        else
                            return '';
                    }else
                        return '';
                }

            },
            adUrl(){

                if(this.advertisement.user !== null ){
                    return '/vehicle/catalog/'+
                        this.advertisement.user.slug + '/' +
                        this.advertisement.category.main_category_slug + '/' +
                        this.advertisement.category.slug + '/' +
                        this.advertisement.slug
                }else{
                    return '/vehicle/catalog/unknown'+
                        this.advertisement.category.main_category_slug + '/' +
                        this.advertisement.category.slug + '/' +
                        this.advertisement.slug
                }

            }
        },
        methods: {
            setSlug() {
                const slugs = {
                    dealer :  this.advertisement.user !== null ? this.advertisement.user.slug: 'unknown',
                    maincategory: this.advertisement.category.main_category_slug,
                    category : this.advertisement.category.slug,
                    slug : this.advertisement.slug
                };

                this.$emit("click", slugs);
            },
            setFav() {
                this.$emit("fav", this.advertisement.id);
            },
            getPrice(){
                if(this.advertisement.converted_price === 'Call for price')
                    return  this.$t('call_for_price');
                else
                    return this.advertisement.converted_price;
            }
        },
    };
</script>

<style scoped lang='scss'>
.ad-thumb {
  margin-bottom: 0 !important;
}
    .adcard-btn {
        padding: 1rem;
}
.adcard-title {
  @apply font-bold font-headline text-xl leading-[1.4rem] mb-[0.6rem] cursor-pointer
    }
    .adcard-title {
        @apply font-bold font-headline text-xl leading-[1.4rem] mb-[0.6rem]
    }
    @media (min-width: 1024px) {
        .adcard-btn {
            padding: 0;
        }
    }
    .adcard-btns {
      @apply md:flex lg:h-[2.8rem] mt-[1.9rem]
    }
.adcard-body {
  @apply mt-[1.2rem] border-white min-h-[6.2rem]
}
.margin-favorite-spacer{
    @apply mt-[1.4rem]
}
</style>
