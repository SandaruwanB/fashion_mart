<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';
    import CategorySlide from "@/components/CategorySlide.vue";
    import TestimonialSlider from "@/components/TestimonialSlider.vue";

    defineProps<{
        categs : Array<{
            id : number,
            name : string,
            type : string,
            image : string
        }>
    }>();

</script>
<template>
    <Head title="Products" />
    <Navbar />
    <div class="container mx-auto py-10 overflow-hidden mt-20">
        <div class="overflow-hidden">
            <h1 class="text-gray-700 text-xl md:text-xl font-semibold tracking-wide">Categories</h1>
            <div class="w-full py-[1px] mt-1 bg-green-400"></div>
        </div>
        <div class="w-full h-screen overflow-hidden">
            <CategorySlide :categs="categs" />
        </div>
    </div>
    <Footer />
</template>
