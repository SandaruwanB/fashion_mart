<script setup lang="ts">
import { Carousel, Slide, Navigation } from 'vue3-carousel';
import { ChevronLeft, ChevronRight, ShoppingCart } from 'lucide-vue-next';

const props = defineProps<{
    products?: Array<{
        id : number,
        name : string,
        sub_name : string,
        available_qty : number,
        sold_qty : number,
        rating : number,
        price : number,
        images : string[],
    }>
}>();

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

const addToCart = (slide : number)=>{
    console.log(slide);
}
</script>
<template>
    <div class="mt-10 relative hidden md:inline-block md:mb-10">
        <Carousel class="bg-rgba(0,0,0,0.4)" v-bind="mainCarouselConfMd">
            <Slide v-for="(product, index) in props.products" :key="index">
                <div class="px-5 text-left bg-transparent">
                    <img :src="product.images[0]" alt="Product Image" class="w-full mt-4 h-auto mb-4 rounded-md">
                    <div class="flex justify-between">
                        <h3 class="text-lg font-bold text-white">{{ product.name }}</h3>
                        <h3 class="text-green-400 font-semibold">{{ product.price }} LKR</h3>
                    </div>
                    <div class="p-0 m-0 mb-4">
                        <span class="text-sm text-gray-100">{{ product.sub_name }}</span>
                    </div>
                    <div class="flex items-center mb-2">
                        <span v-for="i in 5" :key="i" class="text-yellow-300 text-xl">
                            {{ i <= product.rating ? '★' : '☆' }}
                        </span>
                        <span class="ml-2 text-lg text-gray-200">({{ product.rating }})</span>
                    </div>
                    <button
                        @click="addToCart(product.id)"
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
            <Slide v-for="(product, index) in props.products" :key="index">
                <div class="px-5 text-left bg-transparent">
                    <img :src="product.images[0]" alt="Product Image" class="mt-4 w-full h-36 bg-cover mb-4 rounded-md">
                    <div class="flex justify-between">
                        <h3 class="text-lg font-semibold mb-2 text-white">{{ product.name }}</h3>
                        <h3>{{ product.price }} LKR</h3>
                    </div>
                    <div class="flex items-center mb-2">
                        <span v-for="i in 5" :key="i" class="text-yellow-300 text-xl">
                        {{ i <= product.rating ? '★' : '☆' }}
                        </span>
                        <span class="ml-2 text-lg text-gray-200">({{ product.rating }})</span>
                    </div>
                    <button
                        @click="addToCart(product.id)"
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
