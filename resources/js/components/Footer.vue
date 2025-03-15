<script setup lang="ts">
    import { Link } from '@inertiajs/vue3';
    import { FaCopyright } from 'oh-vue-icons/icons';
</script>
<template>
    <div class="w-full bg-gray-800 min-h-32 flex flex-col justify-center items-center">
        <div class="text-white text-center pt-10 mb-5">
            <h1>Logo</h1>
            <h5 class=" font-extrabold italic tracking-wider">Dream Cloths At Your Doorsteps</h5>
        </div>
        <div class="py-5">
            <span>icons</span>
        </div>
        <div class="pb-10">
            <h4 class="text-white font-normal tracking-wide"><FaCopyright /> Copyright <Link :href="route('home')" class="font-extrabold uppercase text-green-500">fashion mart.</Link> Allright reserved 2025</h4>
        </div>
    </div>
</template>
