<template>
    <div class="w-full" :class="wrapper">
        <div class="grid grid-cols-12 gap-4 mb-5">
            <div class="col-span-2 shadow rounded relative" v-for="(img, index) in preview" :key="index">
                <button @click.prevent="remove(img)"
                        class="absolute right-0 bg-blue-700 w-3 h-3 flex items-center justify-center top-0 mr-2 mt-2 text-white text-xs rounded">
                    <close/>
                </button>
                <img :src="img.value" class="w-full h-20 object-contain"/>
            </div>
        </div>
        <div
                @click="showExplorer"
                @drop.prevent="handleDrop"
                @dragenter.prevent @dragover.prevent
                class="cursor-pointer border-2 border-dashed border-gray-200 h-[14.4rem] flex justify-center items-center">

            <div class="flex flex-col items-center">
                <ImageUpload/>
                <p class="mt-2 text-gray-400 text-sm text-center">{{$t('you_can_add_several_pic')}}<br>
                    {{$t('allowed_formats')}}
                </p>
                <input ref="inputFile" class="hidden" :accept="accept" type="file" multiple @input="handleChange"/>
            </div>
        </div>
    </div>
</template>

<script>
    import ImageUpload from '../Svg/ImageUpload.vue'
    import Close from '../Svg/Close.vue'

    export default {
        props: {
            value: {
                type: Array,
                default: function(){
                    return []
                }
            },
            accept: {
                type: String,
                default: 'image/jpeg, image/png, image/svg'
            },
            single: {
                type: Boolean,
                default: false
            },
            wrapperClass: {
                type: String,
                default: null
            }
        },
        components: {
            ImageUpload,
            Close,
        },
        data() {
            return {
                files: [],
                initialImages: [],
                initialPreview: true,
            }
        },
        computed: {
            preview() {
                let result = [];
                let files = this.files.map(file => URL.createObjectURL(file));


                //single upload only
                if(this.single && files.length > 0){
                    this.files = [];
                    this.initialImages = [];
                    return [{
                        index:index,
                        retrieved : false,
                        value : files[0]
                    }];

                }

                //define initial images
                if(this.value.length > 0 && this.initialPreview === true){
                    this.initialImages = this.value;
                    this.initialPreview = false;
                }

                //initial images
                let index = 0;
                this.initialImages.forEach(function(item){

                    let object = {
                        index: index,
                        retrieved : true,
                        value : item
                    };
                    result.push(object);
                    index +=1;
                });


                if(files.length > 0){
                    let index = 0;
                    files.forEach(function(item){
                        let object = {
                            index:index,
                            retrieved : false,
                            value : item
                        };
                        index += 1;
                        result.push(object);
                    })
                }

                return result;
            },
            wrapper() {
                return this.wrapperClass;
            }
        },
        methods: {
            showExplorer() {
                this.$refs.inputFile.click()
            },
            handleDrop(e) {
                const files = [...e.dataTransfer.files]

                this.emitFiles(files)
            },
            remove(img) {
                if(img.retrieved){
                    this.initialImages = this.initialImages.filter((image, key) => key !== img.index);
                }else{
                    this.files = this.files.filter((file, key) => key !== img.index)
                }
                this.$emit('input', this.files );
                this.$emit('remove', img.value);
            },
            emitFiles(files = []) {
                files.forEach(file => {
                    this.files = [...this.files, file]
                })
                this.$emit('input', this.files)

            },
            handleChange(e) {
                const files = [...e.currentTarget.files]

                this.emitFiles(files)
            }
        }
    }
</script>