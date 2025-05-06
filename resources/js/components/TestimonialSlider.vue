<script setup lang="ts">
import { ref } from 'vue';
import { Carousel, Slide } from 'vue3-carousel';
import { Star } from 'lucide-vue-next';

const mainCarouselConfMd = {
    itemsToShow: 3,
    wrapAround: true,
    autoplay: 3500,
}
const mainCarouselConfSm = {
    itemsToShow: 1.5,
    wrapAround: true,
    autoplay: 3500,
}

const starsCount = 5;

const images = ref<string[]>([
  'https://picsum.photos/id/237/1024/800',
  'https://picsum.photos/id/238/1024/800',
  'https://picsum.photos/id/239/1024/800'
]);
</script>
<template>
    <div class="mt-10 relative hidden md:inline-block md:mb-10 overflow-hidden">
        <Carousel class="bg-rgba(0,0,0,0.4) overflow-hidden" v-bind="mainCarouselConfMd">
            <Slide v-for="(slide,index) in images" :key="index">
                <div class="px-5 text-left bg-transparent overflow-hidden">
                    <div class="flex justify-center">
                        <img :src="slide" alt="Product Image" class="w-20 h-20 mt-4 object-cover mb-4 rounded-full">
                    </div>
                    <h3 class="text-lg font-bold text-gray-700 text-center">Nimal Karunapala</h3>
                    <div class="my-2 flex justify-center text-green-500">
                        <v-icon v-for="n in starsCount" :key="n" name="fa-star" scale="1.2" />
                    </div>
                    <div class="p-0 m-0 mb-4 px-20 text-center">
                        <span class="text-sm text-gray-400">daksgh shjdgashjd sadjhas jhdgasd asjhdb jhasbd
                            asdlhasjdh asdkjdkjasd nasdjknasjd asdkjnaskd assdkjnaskd askdnkjasnd askdjnasd
                        </span>
                    </div>
                </div>
            </Slide>
        </Carousel>
    </div>
    <div class="mt-10 relative inline-block md:hidden mb-10 overflow-hidden">
        <Carousel class="bg-rgba(0,0,0,0.4) overflow-hidden" v-bind="mainCarouselConfSm">
            <Slide v-for="(slide,index) in images" :key="index">
                <div class="px-5 text-left bg-transparent">
                    <div class="flex justify-center">
                        <img :src="slide" alt="Product Image" class=" w-10 h-10 mt-4 object-cover mb-4 rounded-full">
                    </div>
                    <h3 class="text-lg font-bold text-gray-700 text-center">Sanath Nishantha</h3>
                    <div class="my-2"></div>
                    <div class="p-0 m-0 mb-4 px-20 text-center">
                        <span class="text-sm text-gray-400">daksgh shjdgashjd sadjhas jhdgasd asjhdb jhasbd
                            asdlhasjdh asdkjdkjasd nasdjknasjd asdkjnaskd assdkjnaskd askdnkjasnd askdjnasd
                        </span>
                    </div>
                </div>
            </Slide>
        </Carousel>
    </div>
</template>
