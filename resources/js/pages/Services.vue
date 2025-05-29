<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import Navbar from '../components/Navbar.vue';
    import Footer from '@/components/Footer.vue';

    const services = [
        {
            'icon' : 'ri-file-copy-2-fill',
            'name' : 'Double Quality Control',
            'descrip' : 'We inspect every item twice to ensure top quality, perfect stitching, and flawless products before selling.'
        },
        {
            'icon' : 'md-directionsrun-sharp',
            'name' : 'we can come to you',
            'descrip' : 'Our team offers doorstep service, bringing the perfect shopping experience directly to you.'
        },
        {
            'icon' : 'md-alarm-sharp',
            'name' : 'express service',
            'descrip' : 'Get your orders processed and delivered faster with our priority Express Service for a seamless shopping experience.'
        }
    ];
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
        <div class="grid grid-cols-1 gap-10 lg:gap-16 md:grid-cols-3 text-center mt-20">
            <div class="flex flex-col justify-center" v-for="service in services" v-bind:key="service.name">
                <div class="flex justify-center">
                    <div class="bg-green-600 p-3 rounded-full text-white">
                        <v-icon :name="service.icon" scale="2" />
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-xl uppercase font-extrabold tracking-wide">{{ service.name }}</span>
                </div>
                <div class="mt-6 px-5">
                    <span class="text-gray-500">{{ service.descrip }}</span>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>
