<script lang="ts" setup>
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Swal from 'sweetalert2';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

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
        }>
    }
}>();

const filteredProducts = computed(() =>
    (props.products?.data ?? []).filter(product =>
        product.name.toLowerCase().includes(search.value.toLowerCase())
    )
);

const viewProduct = (id : number)=>{
    return router.visit(route('seller.products.view', {id}));
}

const deleteProduct = (id : number)=>{
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#d1d1d1",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('seller.products.remove', {id}), {
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Removed!",
                        text: "Product has been deleted.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/contacts?page=${page}`);
    }
}
</script>

<template>
    <Head title="My products" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <SellerSideBar class="hidden md:fixed md:inset-y-0 md:left-0 md:block md:w-64 md:h-screen" />
        <div class="flex-1 p-4 md:p-8 md:ml-64 overflow-y-auto h-screen">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <h1 class="text-2xl font-bold text-gray-700">My Products</h1>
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
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5" v-if="filteredProducts.length > 0">
                <div
                    v-for="product in filteredProducts"
                    :key="product.id"
                    class="flex flex-col items-center rounded-lg bg-white shadow transition hover:shadow-lg"
                >
                    <img :src="product.images[0] || '/images/demo.svg'" :alt="product.name" class="mb-4 h-40 w-full rounded object-cover" />
                    <div class="w-full flex justify-between px-2">
                        <h2 class="text-lg font-semibold">{{ product.name }}</h2>
                        <span class="text-base font-bold text-indigo-600">Rs. {{ product.price }}</span>
                    </div>
                    <div class="text-start w-full px-2 text-gray-400">
                        <span>{{ product.sub_name }}</span>
                        <div class="flex justify-between">
                            <span class="text-red-700">{{ product.available_qty }} available</span>
                            <span class="text-green-700">{{ product.sold_qty }} sold</span>
                        </div>
                    </div>
                    <div class="flex items-center mb-1">
                        <span v-for="i in 5" :key="i" class="text-yellow-400 text-lg">
                            {{ i <= product.rating ? '★' : '☆' }}
                        </span>
                        <span class="ml-2 text-gray-500 text-sm">({{ product.rating }})</span>
                    </div>
                    <div class="w-full px-2 pb-3 mt-2">
                        <button @click="deleteProduct(product.id)" class="text-white bg-red-500 px-2 py-1 rounded-sm hover:bg-red-700">Remove</button>
                        <button @click="viewProduct(product.id)" class="ml-3 text-white bg-gray-500 px-2 py-1 hover:bg-gray-700 rounded-sm">View</button>
                    </div>
                </div>
            </div>
            <div class="w-full bg-[rgba(0,0,255,0.3)] text-center border border-blue-900" v-else>
                <span class="py-1">No Products to show</span>
            </div>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(products.current_page - 1, products.last_page)"><ChevronLeft /></button>
                {{ products.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(products.current_page + 1, products.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </div>
</template>
