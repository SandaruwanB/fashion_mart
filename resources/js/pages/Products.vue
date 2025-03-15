<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import Navbar from '../components/Navbar.vue';
    import Footer from '@/components/Footer.vue';
</script>
<template>
    <Head title="Products" />
    <Navbar />
    <div class="w-full h-screen flex justify-center items-center">
        <h1>Products page</h1>
    </div>
    <Footer />
</template>
