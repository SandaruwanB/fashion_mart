<script lang="ts" setup>
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="My sales" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <SellerSideBar class="hidden md:fixed md:inset-y-0 md:left-0 md:block md:w-64 md:h-screen" />
        <div class="flex-1 p-4 md:p-8 md:ml-64 overflow-y-auto h-screen">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <h1 class="text-2xl font-bold text-gray-700">My Sales</h1>
                <div class="flex flex-col gap-2 md:flex-row md:items-center">
                    <input
                        type="text"
                        placeholder="Search orders..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                    <Link :href="route('seller.products.create')"
                        class="mt-2 md:mt-0 md:ml-4 rounded bg-indigo-600 px-4 py-2 text-white font-semibold hover:bg-indigo-700 transition"
                    >
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
