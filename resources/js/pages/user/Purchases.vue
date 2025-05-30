<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

const search = ref('');

const props = defineProps<{
    sales: {
        total : number,
        per_page : number,
        current_page : number,
        last_page : number,
        data : Array<{
            id : number,
            qty : number,
            unit_price : number,
            total_price : number,
            status : number,
            payment_status : string,
            payment_method : string,
            updated_at : string,
            product : {
                name : string,
                images : string[]
            }
        }>
    },
}>();
console.log(props);
watch(search, (newSearch) => {
    router.get(route('purchse.history'), { search: newSearch }, {
        preserveState: true,
        replace: true,
    });
});

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/purchase/history?page=${page}`);
    }
}

</script>
<template>
    <Head title="My purchases" />
    <Navbar />
        <div class="min-h-screen bg-gray-100 p-6">
            <div class="mx-auto mt-32 max-w-6xl">
                <div class="flex justify-between">
                    <h2 class="text-3xl font-bold">My purchasing history</h2>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search history..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                </div>
                <div v-if="props.sales.data.length === 0" class="col-span-2 py-20 text-center text-gray-600">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7h11L17 13M9 21a1 1 0 100-2 1 1 0 000 2zm6 0a1 1 0 100-2 1 1 0 000 2z"
                        />
                    </svg>
                    <h2 class="mt-4 text-xl font-semibold">You dont have purchases yet.</h2>
                    <p class="mt-1 text-sm">Looks like you haven't added anything yet.</p>
                    <Link href="/products" class="mt-6 inline-block rounded bg-green-600 px-6 py-2 text-white hover:bg-green-700">Shop Now</Link>
                </div>
                <div v-else class="space-y-4 md:col-span-2 mt-10">
                    <div v-for="(item, index) in props.sales.data" :key="index" class="flex items-center rounded-lg bg-white p-4 shadow">
                        <img :src="item.product.images[0] ?? ''" alt="item.product.name" class="h-24 w-24 rounded-lg object-cover" />
                        <div class="ml-4 flex-1">
                            <h4 class="text-lg font-semibold">{{ item.product.name }}</h4>
                            <p class="text-gray-500">Rs. {{ item.unit_price.toFixed(2) }} x {{ item.qty }} Units</p>
                        </div>
                        <div class="w-24 text-right">
                            <p class="font-semibold">Rs. {{ (item.total_price).toFixed(2) }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-10 flex items-center">
                    <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(sales.current_page - 1, sales.last_page)"><ChevronLeft /></button>
                    {{ sales.current_page }}
                    <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(sales.current_page + 1, sales.last_page)"><ChevronRight /></button>
                </div>
            </div>
        </div>
    <Footer />
</template>
