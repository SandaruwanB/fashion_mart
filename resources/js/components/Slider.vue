<script setup lang="ts">
import { ref } from 'vue';
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

const mainCarouselConf = {
    itemsToShow: 1,
    wrapAround: true,
    autoplay: 3500,
}

const images = ref<string[]>([
  'https://picsum.photos/id/237/1024/800',
  'https://picsum.photos/id/238/1024/800',
  'https://picsum.photos/id/239/1024/800'
])
</script>

<template>
    <div class="mt-10 relative hidden md:inline-block md:mb-10">
        <Carousel class="bg-rgba(0,0,0,0.4)" height="600" v-bind="mainCarouselConf">
            <Slide v-for="(slide,index) in images" :key="index">
                <span class="absolute text-white font-bold text-4xl">Hello</span>
                <img :src="slide" class="w-full object-cover" alt="img">
            </Slide>
            <template #addons>
                <Navigation >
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
                </Navigation >
                <Pagination />
            </template>
        </Carousel>
    </div>
    <div class="mt-12 relative inline-block md:hidden md:mb-10">
        <Carousel class="bg-rgba(0,0,0,0.4)" height="300" v-bind="mainCarouselConf">
            <Slide v-for="(slide,index) in images" :key="index">
                <span class="absolute text-white font-bold text-4xl">Hello</span>
                <img :src="slide" class="w-full object-cover" alt="img">
            </Slide>
            <template #addons>
                <Navigation >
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
                </Navigation >
                <Pagination />
            </template>
        </Carousel>
    </div>
</template>

<style scoped>
    ::v-deep(.carousel__pagination-button) {
        background-color: #ccc;
        width: 10px;
        height: 10px;
        border-radius: 9999px;
        margin: 0 4px;
    }

    ::v-deep(.carousel__pagination-button--active) {
        background-color: #facc15 !important;
        transform: scale(1.3);
    }
</style>
