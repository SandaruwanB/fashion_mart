<script setup lang="ts">
import { ref } from 'vue';
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel';
import { ChevronLeft, ChevronRight, ShoppingCart } from 'lucide-vue-next';

const mainCarouselConfMd = {
    itemsToShow: 5.5,
    wrapAround: true,
    autoplay: 3500,
}
const mainCarouselConfSm = {
    itemsToShow: 1.5,
    wrapAround: true,
    autoplay: 3500,
}

const images = ref<string[]>([
  'https://picsum.photos/id/237/1024/800',
  'https://picsum.photos/id/238/1024/800',
  'https://picsum.photos/id/239/1024/800'
])

const addToCart = (slide:number)=>{

}
</script>
<template>
    <div class="mt-10 relative hidden md:inline-block md:mb-10">
        <Carousel class="bg-rgba(0,0,0,0.4)" v-bind="mainCarouselConfMd">
            <Slide v-for="(slide, index) in images" :key="index">
                <div class="px-5 text-left bg-transparent">
                    <img :src="slide" alt="Product Image" class="w-full mt-4 h-auto mb-4 rounded-md">
                    <div class="flex justify-between">
                        <h3 class="text-lg font-bold text-white">Test</h3>
                        <h3 class="text-green-400 font-semibold">2300.00 LKR</h3>
                    </div>
                    <div class="p-0 m-0 mb-4">
                        <span class="text-sm text-gray-100">daksgh shjdg ashjd sadjhas jhdgasd asjhdb jhasbd</span>
                    </div>
                    <button
                        @click="addToCart(index)"
                        class="px-1 py-1 mb-4 bg-[rgba(0,0,255,0.3)] text-white rounded-md hover:bg-blue-700"
                    >
                        <ShoppingCart />
                    </button>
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
            <Slide v-for="(slide, index) in images" :key="index">
                <div class="px-5 text-left bg-transparent">
                    <img :src="slide" alt="Product Image" class="w-full mt-4 h-auto mb-4 rounded-md">
                    <div class="flex justify-between">
                        <h3 class="text-lg font-semibold mb-2 text-white">Ewww</h3>
                        <h3>2300.00 LKR</h3>
                    </div>
                    <button
                        @click="addToCart(index)"
                        class="px-1 py-1 mb-4 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                    >
                        <ShoppingCart />
                    </button>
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
