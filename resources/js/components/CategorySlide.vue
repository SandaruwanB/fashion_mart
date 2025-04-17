<script setup lang="ts">
import { ref } from 'vue';
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel';
import { ChevronLeft, ChevronRight, ShoppingCart } from 'lucide-vue-next';

const mainCarouselConfMd = {
    itemsToShow: 8.5,
    wrapAround: true,
    autoplay: false,
}
const mainCarouselConfSm = {
    itemsToShow: 1.5,
    wrapAround: true,
    autoplay: false,
}

defineProps<{
    categs : Array<{
        id : number,
        name : string,
        type : string,
        image : string
    }>
}>();

const images = ref<string[]>([
  'https://picsum.photos/id/237/1024/800',
  'https://picsum.photos/id/238/1024/800',
  'https://picsum.photos/id/239/1024/800'
])

const filter = (id:number)=>{

}
</script>
<template>
    <div class="mt-10 relative hidden md:inline-block md:mb-10">
        <Carousel class="bg-rgba(0,0,0,0.4)" v-bind="mainCarouselConfMd">
            <Slide v-for="(categ, index) in categs" :key="categ.id">
                <div class="px-5 text-left bg-transparent">
                    <img :src="categ.image" alt="categ_img" class="w-full mt-4 h-auto mb-4 rounded-md cursor-pointer">
                    <div class="text-center cursor-pointer">
                        <h3 class="text-lg font-bold uppercase">{{ categ.name }}</h3>
                        <p class="mt-0 pt-0 text-sm">{{ categ.type }}</p>
                    </div>
                </div>
            </Slide>
            <template #addons>
                <Navigation>
                    <template #prev>
                        <button class="text-white absolute left-4 rounded-full z-10 bg-[rgba(0,0,0,0.4)] hover:bg-black p-1">
                            <ChevronLeft />
                        </button>
                    </template>
                    <template #next>
                        <button class="text-white absolute right-4 rounded-full z-10 bg-[rgba(0,0,0,0.4)] hover:bg-black p-1">
                            <ChevronRight />
                        </button>
                    </template>
                </Navigation>
            </template>
        </Carousel>
    </div>
    <div class="mt-10 relative inline-block md:hidden mb-10">
        <Carousel class="bg-rgba(0,0,0,0.4)" v-bind="mainCarouselConfSm">
            <Slide v-for="(categ, index) in categs" :key="categ.id">
                <div class="px-5 text-left bg-transparent">
                    <img :src="categ.image" alt="categ_img" class="w-full mt-4 h-auto mb-4 rounded-md">
                    <div class="text-center">
                        <h3 class="text-lg font-bold uppercase">{{ categ.name }}</h3>
                        <p class="mt-0 pt-0 text-sm">{{ categ.type }}</p>
                    </div>
                </div>
            </Slide>
            <template #addons>
                <Navigation>
                    <template #prev>
                        <button class="text-white absolute left-4 rounded-full z-10 bg-[rgba(0,0,0,0.4)] hover:bg-black p-1">
                            <ChevronLeft />
                        </button>
                    </template>
                    <template #next>
                        <button class="text-white absolute right-4 rounded-full z-10 bg-[rgba(0,0,0,0.4)] hover:bg-black p-1">
                            <ChevronRight />
                        </button>
                    </template>
                </Navigation>
            </template>
        </Carousel>
    </div>
</template>
