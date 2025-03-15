<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';

    const currYear = new Date().getFullYear();
</script>
<template>
    <div class="w-full bg-gray-800 min-h-32 flex flex-col justify-center items-center">
        <div class="text-white text-center pt-10 mb-5">
            <div class="flex justify-center">
                <img :src="'/images/logo.webp'" alt="logo" width="100">
            </div>
            <h5 class=" font-extrabold italic tracking-wider">Dream Cloths At Your Doorsteps</h5>
        </div>
        <div class="py-5 mb-4">
            <div class="flex">
                <a href="" class="bg-green-600 p-2 rounded-full text-white mr-2"><v-icon name="fa-twitter" scale="1.2" /></a>
                <a href="" class="bg-green-600 p-2 rounded-full text-white ml-2 mr-2"><v-icon name="fa-facebook-f" scale="1.2" /></a>
                <a href="" class="bg-green-600 p-2 rounded-full text-white ml-2 mr-2"><v-icon name="fa-instagram" scale="1.2" /></a>
                <a href="" class="bg-green-600 p-2 rounded-full text-white ml-2"><v-icon name="fa-linkedin-in" scale="1.2" /></a>
            </div>
        </div>
        <div class="pb-10 text-center px-2 md:px-0" >
            <h4 class="text-white font-normal tracking-wide"><v-icon name="fa-regular-copyright" scale="0.85" /> Copyright <Link :href="route('home')" class="font-extrabold uppercase text-green-500">fashion mart.</Link> Allright reserved <v-icon name="fa-regular-copyright" scale="0.85" /> {{ currYear }}</h4>
        </div>
    </div>
</template>
