<script setup lang="ts">
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { reactive } from 'vue';
import { type SharedData, type User } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage<SharedData>();
const user = page.props.auth.user as User;

defineProps<{
    slides : Array<{
        image : string,
        heading : string,
        sub_title : string,
        is_active : boolean
    }>
}>();
const mainCarouselConf = reactive({
    itemsToShow: 1,
    wrapAround: true,
    autoplay: 3500,
});
</script>

<template>
    <div class="mt-10 relative w-full hidden md:inline-block md:mb-10">
        <Carousel height="600" v-bind="mainCarouselConf">
            <Slide v-for="(slide,index) in slides" :key="index">
                <div class=" absolute z-50 w-full h-full flex justify-center items-center flex-col text-center">
                    <span class="text-white font-bold text-5xl px-4">{{ slide.heading }}</span>
                    <span class="text-white mt-5 text-lg tracking-wide px-4">{{ slide.sub_title }}</span>
                    <div class="mt-10" v-if="!user">
                        <Link :href="route('login')" class="px-8 py-2 bg-white border-2 border-white rounded-sm text-lg text-black font-bold tracking-wide hover:text-white hover:bg-transparent">Get Started</Link>
                    </div>
                    <div class="mt-10" v-else>
                        <Link :href="route('products')" class="px-8 py-2 bg-white border-2 border-white rounded-sm text-lg text-black font-bold tracking-wide hover:text-white hover:bg-transparent">Start Shopping</Link>
                    </div>
                </div>
                <img :src="slide.image" class="w-full h-full object-cover brightness-50" alt="img">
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
            </template>
        </Carousel>
    </div>
    <div class="mt-12 relative w-full inline-block md:hidden md:mb-10">
        <Carousel height="300" v-bind="mainCarouselConf">
            <Slide v-for="(slide,index) in slides" :key="index">
                <div class=" absolute z-50 w-full h-full flex justify-center items-center flex-col text-center">
                    <span class="text-white font-bold text-2xl px-4">{{ slide.heading }}</span>
                    <span class="text-white mt-5 text-md px-4">{{ slide.sub_title }}</span>
                    <div class="mt-10">
                        <button class="px-4 py-1 bg-white border-2 border-white rounded-sm text-lg text-black font-bold tracking-wide hover:text-white hover:bg-transparent">Get Started</button>
                    </div>
                </div>
                <img :src="slide.image" class="w-full h-full object-cover brightness-50" alt="img">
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
