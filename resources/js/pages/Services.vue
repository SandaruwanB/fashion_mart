<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Navbar from '../components/Navbar.vue';
import Footer from '@/components/Footer.vue';
</script>

<template>
    <Head title="Services" />
    <Navbar />
    <div class="container mx-auto text-center mt-40 mb-10 md:mb-40 px-3 md:px-0">
        <h1 class="text-gray-800 font-bold text-[2rem] mb-2">Services</h1>
        <div class="w-full h-[3px] px-2 bg-green-600"></div>
        <div class="px-5 text-center mt-3 text-lg tracking-wide text-gray-500">
            Welcome to Fashion Mart - Your one-stop fashion destination! At Fashion Mart, We bring you the latest trends and timeless styles at unbeatable prices.
            Our services are designed to ensure a seamless and enjoyable shoping experience for all fashion lovers.
        </div>
    </div>
    <Footer />
</template>
