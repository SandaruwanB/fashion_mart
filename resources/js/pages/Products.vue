<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';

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
    <div class="w-full h-screen">

    </div>
    <Footer />
</template>
