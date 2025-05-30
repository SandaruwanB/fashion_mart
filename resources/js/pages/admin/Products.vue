<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Products',
        href: 'admin/products',
    },
];

const search = ref('');
const props = defineProps<{
    products : {
        total : number,
        per_page : number,
        current_page : number,
        last_page : number,
        data : Array<{
            id : number,
            name : string,
            sub_name : string,
            available_qty : number,
            sold_qty : number,
            rating : number,
            price : number,
            images : string[],
            seller? : {
                name : string
            }
        }>
    }
}>();

const filteredProducts = computed(() =>
    (props.products?.data ?? []).filter(product =>
        product.name.toLowerCase().includes(search.value.toLowerCase())
    )
);

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/sell/products?page=${page}`);
    }
}

</script>
<template>
    <Head title="Products" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-10">
            <div class="flex justify-between">
                <div>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search products..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                </div>
                <div></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400 px-2">
                        <th class="text-center py-2">#</th>
                        <th class="text-start py-2">Product name</th>
                        <th class="text-start py-2">Owned</th>
                        <th class="text-end py-2">Available qty</th>
                        <th class="py-2 text-end">Sold qty</th>
                        <th class="text-end py-2">Rating</th>
                        <th class="text-end px-4 py-2">Unit perice</th>
                    </tr>
                </thead>
                <tbody v-if="props.products.data.length > 0">
                    <tr v-for="(product, index) in filteredProducts" v-bind:key="product.id" class="bg-gray-100 hover:bg-gray-200">
                        <td class="py-2 text-center">{{ index + 1 }}</td>
                        <td class="py-2">{{ product.name }}</td>
                        <td class="py-2">{{ product.seller?.name ?? 'N/A' }}</td>
                        <td class="py-2 text-end">{{ product.available_qty }}</td>
                        <td class="py-2 text-end">{{ product.sold_qty }}</td>
                        <td class="py-2 text-end">{{ product.rating }}</td>
                        <td class="py-2 px-4 text-end">{{ product.price.toFixed(2) }}</td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td class="text-center py-2" colspan="7">No products to show</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(products.current_page - 1, products.last_page)"><ChevronLeft /></button>
                {{ products.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(products.current_page + 1, products.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </AppLayout>
</template>
