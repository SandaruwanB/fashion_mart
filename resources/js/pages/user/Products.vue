<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';

    defineProps<{
        products : Array<{
            name : string,
            sub_name : string,
            description : string,
            available_qty : number | null,
            sold_qty : number | null,
            rating : number | null,
            colors : Array<[]>,
            images : Array<[]>,
        }>
    }>();
</script>
<template>
    <Head title="My products" />
    <Navbar />
    <div class="container mx-auto py-10 min-h-[70vh] overflow-hidden mt-20">
        <div class="overflow-hidden">
            <h1 class="text-gray-700 text-md md:text-lg font-semibold tracking-wide">My Products</h1>
            <div class="w-full py-[1px] bg-green-400"></div>
        </div>
        <div class="mt-10 mb-10">
            <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-800">Create New Product</button>
            <div class="mt-4" v-if="products.length > 0">
                <div>

                </div>
            </div>
            <div class="mt-6" v-else>
                <div class="text-center bg-[rgba(0,0,255,0.2)] border border-blue-800 py-2 rounded-lg">No products to show</div>
            </div>
        </div>
    </div>
    <Footer />
</template>
