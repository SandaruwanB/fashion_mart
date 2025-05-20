<script lang="ts" setup>
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <div class="flex flex-1 flex-col md:flex-row">
            <SellerSideBar class="hidden md:block" />
            <div class="flex-1 p-4 md:p-8">
                <!-- Dashboard content -->
            </div>
        </div>
    </div>
</template>
