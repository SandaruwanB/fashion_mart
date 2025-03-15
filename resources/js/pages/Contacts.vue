<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Navbar from '@/components/Navbar.vue';
import Footer from '@/components/Footer.vue';
</script>

<template>
    <Head title="Contacts" />
    <Navbar />
    <div class="w-full text-center mt-40 mb-10 md:mb-40 px-3 md:px-0">
        <div class="container mx-auto">
            <h1 class="text-gray-800 font-bold text-[2rem] mb-2">Contact Us</h1>
            <div class="w-full h-[3px] px-2 bg-green-600"></div>
        </div>
    </div>
    <Footer />
</template>
