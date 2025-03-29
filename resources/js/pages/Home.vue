<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '../components/Navbar.vue';
import Footer from '@/components/Footer.vue';
</script>

<template>
    <Head title="Welcome" />
    <Navbar />
    <div class="w-full h-screen flex justify-center items-center">
        <h1>Home page</h1>
    </div>
    <Footer />
</template>
