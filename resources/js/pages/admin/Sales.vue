<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Sales',
        href: 'admin/sales',
    },
];

const search = ref('');

const props = defineProps<{
    sales: {
        id : number,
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

watch(search, (newSearch) => {
    router.get(route('admin.sales'), { search: newSearch }, {
        preserveState: true,
        replace: true,
    });
});

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/contacts?page=${page}`);
    }
}

</script>
<template>
    <Head title="Sales" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-10">
            <div class="flex justify-between">
                <div>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search sales..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                </div>
                <div></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400 px-2">
                        <th class="text-start py-2">Product</th>
                        <th class="text-start py-2">Buyer</th>
                        <th class="text-center py-2">Date</th>
                        <th class="text-end py-2">Quantity</th>
                        <th class="text-end py-2">Unit price</th>
                        <th class="py-2 text-end">Total price</th>
                    </tr>
                </thead>
                <tbody v-if="props.sales.data.length > 0">
                    <tr v-for="sale in props.sales.data" v-bind:key="sale.id" class="bg-gray-100 hover:bg-gray-200">
                        <td>{{ sale.product.name }}</td>
                        <td>{{ sale.buyer.name }}</td>
                        <td class="py-2 text-center">{{ sale.updated_at.split('T')[0] }}</td>
                        <td class="py-2 text-end">{{ sale.qty }}</td>
                        <td class="py-2 text-end">{{ sale.unit_price }} LKR</td>
                        <td class="py-2 text-end">{{ sale.total_price }} LKR</td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr class="bg-gray-100 hover:bg-gray-200">
                        <td colspan="6" class="py-2 text-center">No sales to show</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(sales.current_page - 1, sales.last_page)"><ChevronLeft /></button>
                {{ sales.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(sales.current_page + 1, sales.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </AppLayout>
</template>
