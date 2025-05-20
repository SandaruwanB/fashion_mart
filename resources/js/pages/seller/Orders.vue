<script lang="ts" setup>
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';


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
            buyer : {
                name : string
            },
            product : {
                name : string
            }
        }>
    },
}>();

const search = ref('');
const filteredSales = computed(() =>
    props.sales.data.filter(sale =>
        sale.buyer.name.toLowerCase().includes(search.value.toLowerCase()) ||
        sale.product.name.toLowerCase().includes(search.value.toLowerCase())
    )
);

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/contacts?page=${page}`);
    }
}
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
                        v-model="search"
                        type="text"
                        placeholder="Search orders..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded shadow">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="px-4 py-2 text-left">Order ID</th>
                            <th class="px-4 py-2 text-left">Product</th>
                            <th class="px-4 py-2 text-left">Buyer</th>
                            <th class="px-4 py-2 text-left">Quantity</th>
                            <th class="px-4 py-2 text-left">Total</th>
                            <th class="px-4 py-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="sale in filteredSales" :key="sale.id" class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ sale.id }}</td>
                            <td class="px-4 py-2">{{ sale.product.name }}</td>
                            <td class="px-4 py-2">{{ sale.buyer.name }}</td>
                            <td class="px-4 py-2">{{ sale.qty }}</td>
                            <td class="px-4 py-2">Rs. {{ sale.total_price }}</td>
                            <td class="px-4 py-2">{{ sale.updated_at.split('T')[0] }}</td>
                        </tr>
                        <tr v-if="filteredSales.length === 0">
                            <td colspan="6" class="text-center py-4 text-gray-400">No sales found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(props.sales.current_page - 1, props.sales.last_page)"><ChevronLeft /></button>
                {{ props.sales.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(props.sales.current_page + 1, props.sales.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </div>
</template>
