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
        <div class="container mx-auto grid grid-cols-1 gap-5 mt-20 md:grid-cols-3 text-start">
            <div>
                <div class="grid grid-cols-5 gap-3">
                    <div class="flex justify-center text-green-700">
                        <v-icon name="ri-map-pin-line" scale="1.8" />
                    </div>
                    <div class="col-span-4">
                        <h2 class="text-2xl text-gray-700 font-medium">Location :</h2>
                        <h6 class="mt-1 text-gray-500">Fashion Mart, Keppitigala Road, Rideegama.</h6>
                    </div>
                </div>
                <div class="grid grid-cols-5 mt-10 gap-3">
                    <div class="flex justify-center text-green-700">
                        <v-icon name="md-email-outlined" scale="1.8" />
                    </div>
                    <div class="col-span-4">
                        <h2 class="text-2xl text-gray-700 font-medium">Email :</h2>
                        <h6 class="mt-1 text-gray-500">fashionmart@gmail.com</h6>
                    </div>
                </div>
                <div class="grid grid-cols-5 mt-10 gap-3">
                    <div class="flex justify-center text-green-700">
                        <v-icon name="md-call-outlined" scale="1.8" />
                    </div>
                    <div class="col-span-4">
                        <h2 class="text-2xl text-gray-700 font-medium">Call :</h2>
                        <h6 class="mt-1 text-gray-500 tracking-wide">+9477 555 4481 / +9470 262 3115</h6>
                    </div>
                </div>
            </div>
            <div class="col-span-2 mt-10 md:mt-0">
                <form class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="w-full col-span-2 md:col-auto">
                        <input class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Your Name">
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Your Email">
                    </div>
                    <div class="col-span-2 mt-5">
                        <input class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Subject">
                    </div>
                    <div class="col-span-2 mt-5">
                        <textarea class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" rows="4" placeholder="Message"></textarea>
                    </div>
                    <div class="col-span-2 flex justify-center mt-3">
                        <button class="bg-[#16a34a] text-white px-6 py-2 tracking-wide text-lg rounded-3xl hover:bg-green-700 transition-all delay-75 ease-in-out">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <Footer />
</template>
