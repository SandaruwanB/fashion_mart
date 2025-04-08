<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '../components/Navbar.vue';
import Footer from '@/components/Footer.vue';
import { onMounted, ref } from 'vue';
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel'

const images = ref<string[]>([
  'https://picsum.photos/id/237/1024/800',
  'https://picsum.photos/id/238/1024/800',
  'https://picsum.photos/id/239/1024/800'
])
const active = ref(0)

onMounted(() => {
  let i = 0
  setInterval(() => {
    if (i > images.value.length - 1) {
      i = 0
    }
    active.value = i
    i++
  }, 2000)
})

const carouselConfig = {
    itemsToShow: 1,
    wrapAround: true
}

</script>

<template>
    <Head title="Welcome" />
    <Navbar />
        <div class="mt-16 mb-10">
            <Carousel height="600" v-bind="carouselConfig">
                <Slide v-for="(slide,index) in images" :key="index">
                    <img :src="slide" class="w-full bg-cover" alt="img">
                </Slide>
                <template #addons>
                    <Navigation  />
                    <Pagination />
                </template>
            </Carousel>
        </div>
    <Footer />
</template>
