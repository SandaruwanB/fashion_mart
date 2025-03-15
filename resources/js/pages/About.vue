<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Navbar from '@/components/Navbar.vue';
import Footer from '@/components/Footer.vue';
</script>

<template>
    <Head title="About" />
    <Navbar />
    <div class="container mx-auto text-center mt-40 mb-10 md:mb-40 px-3 md:px-0">
        <h1 class="text-gray-800 font-bold text-[2rem] mb-2">About Us</h1>
        <div class="w-full h-[3px] px-2 bg-green-600"></div>
        <div class="mt-10">
            <p class="text-lg text-gray-500 tracking-wide px-5">
                Welcome to Fashion Mart - Redefining your style! At Fashion Mart, we belive that fashion is more than clothing; It's way to express your self. Our mission is to provide stylish, high-quality, and affordable
                apperal that empowers people to look and feel thir best.
            </p>
            <h5 class="text-xl font-extrabold mt-8 text-gray-600">Who We Are ?</h5>
            <p class="text-lg text-gray-500 tracking-wide px-5 mt-2">
                Founded with a passion for fashion, Fashion Mart is an online clothing store dedicated to briging you the latest trends from around the world. Whether you love modern sweetwear, elegant formal attire, or everyday essentials,
                we have something for everyone.
            </p>
            <h5 class="text-xl mt-8 text-gray-600 font-extrabold">Our Vision</h5>
            <p class="text-lg text-gray-500 tracking-wide px-5 mt-2">
              To become a go-to online desitnation for fashion enthusiasts, offering trendy yet affordable clothing without compromising on quality.
            </p>
        </div>
    </div>
    <Footer />
</template>
