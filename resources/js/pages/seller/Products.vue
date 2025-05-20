<script lang="ts" setup>
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const search = ref('');
const products = [
    {
        id: 1,
        name: 'Classic T-Shirt',
        price: 2500,
        image: 'https://via.placeholder.com/200x200?text=Product+1',
    },
    {
        id: 2,
        name: 'Denim Jacket',
        price: 6500,
        image: 'https://via.placeholder.com/200x200?text=Product+2',
    },
    {
        id: 3,
        name: 'Sneakers',
        price: 4200,
        image: 'https://via.placeholder.com/200x200?text=Product+3',
    },
];

const filteredProducts = computed(() =>
    products.filter(product =>
        product.name.toLowerCase().includes(search.value.toLowerCase())
    )
);
</script>

<template>
    <Head title="My products" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <!-- Fixed Sidebar -->
        <SellerSideBar class="hidden md:fixed md:inset-y-0 md:left-0 md:block md:w-64 md:h-screen" />
        <!-- Main Content -->
        <div class="flex-1 p-4 md:p-8 md:ml-64 overflow-y-auto h-screen">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <h1 class="text-2xl font-bold">My Products</h1>
                <div class="flex flex-col gap-2 md:flex-row md:items-center">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search products..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                    <Link :href="route('seller.products.create')"
                        class="mt-2 md:mt-0 md:ml-4 rounded bg-indigo-600 px-4 py-2 text-white font-semibold hover:bg-indigo-700 transition"
                    >
                        + Add Product
                    </Link>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3">
                <div
                    v-for="product in filteredProducts"
                    :key="product.id"
                    class="flex flex-col items-center rounded-lg bg-white p-4 shadow transition hover:shadow-lg"
                >
                    <img :src="product.image" :alt="product.name" class="mb-4 h-32 w-32 rounded object-cover" />
                    <h2 class="mb-2 text-lg font-semibold">{{ product.name }}</h2>
                    <span class="mb-2 text-base font-bold text-indigo-600">Rs. {{ product.price }}</span>
                </div>
            </div>
        </div>
    </div>
</template>
