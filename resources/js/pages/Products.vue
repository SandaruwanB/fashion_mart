<script setup lang="ts">
    import { Head, router } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';
    import CategorySlide from "@/components/CategorySlide.vue";
    import { Search } from 'lucide-vue-next';
    import { ref, computed } from 'vue';
    import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

    const props = defineProps<{
        categs : Array<{
            id : number,
            name : string,
            type : string,
            image : string
        }>,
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

    const search = ref('');

    const filteredProducts = computed(() =>
        props.products.data.filter(product =>
            product.name.toLowerCase().includes(search.value.toLowerCase())
        )
    );

    const goToPage = (page: number, max_pages: number)=>{
        if (page > 0 && page <= max_pages){
            router.get(`/products?page=${page}`);
        }
    }
</script>
<template>
    <Head title="Products" />
    <Navbar />
    <div class="container mx-auto py-10 overflow-hidden mt-20">
        <div class="overflow-hidden">
            <h1 class="text-gray-700 text-md md:text-lg font-semibold tracking-wide">Categories</h1>
            <div class="w-full py-[1px] bg-green-400"></div>
        </div>
        <div class="w-full overflow-hidden">
            <CategorySlide :categs="categs" />
        </div>
        <div class="grid grid-cols-5 gap-4 mt-5">
            <div class="text-center">
                <div class="border border-gray-300 rounded-sm">
                    <h1 class="text-lg text-gray-500 font-semibold mt-2">Filters</h1>
                    <div class="mt-10 px-5 pb-10">
                        <div class="text-start pb-2">
                            <input id="available_products" type="checkbox">
                            <label for="available_products" class="ml-2 text-gray-700">Available Products</label>
                        </div>
                        <div class="text-start pb-2">
                            <input id="price_range" type="checkbox">
                            <label for="price_range" class="ml-2 text-gray-700">Price Range</label>
                        </div>
                        <div class="text-start pb-2">
                            <input id="top_rated" type="checkbox">
                            <label for="top_rated" class="ml-2 text-gray-700">Top Rated</label>
                        </div>
                        <div class="text-start pb-2">
                            <input id="seller" type="checkbox">
                            <label for="seller" class="ml-2 text-gray-700">Seller</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-4">
                <div class="flex justify-between">
                    <div>
                        <h1 class="text-lg">Products</h1>
                    </div>
                    <div class="relative">
                        <input
                            type="text"
                            class="border border-gray-600 pl-8 py-1 rounded-md"
                            placeholder="Search..."
                            v-model="search"
                        />
                        <div class="absolute top-1 left-1">
                            <Search />
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mt-5">
                    <div v-for="product in filteredProducts" :key="product.id" class="bg-white shadow p-2">
                        <img
                          :src="product.images[0]"
                          class="rounded-sm h-40 object-cover mx-auto"
                          alt="product"
                        />
                        <div class="flex justify-between mt-2">
                            <h1 class="font-bold text-lg">{{ product.name }}</h1>
                            <h1 class="text-green-500 font-bold">{{ product.price }} LKR</h1>
                        </div>
                        <div>
                            <div class="flex items-start mb-2">
                                <span v-for="i in 5" :key="i" class="text-yellow-800 text-xl">
                                {{ i <= product.rating ? '★' : '☆' }}
                                </span>
                                <span class="ml-2 text-lg text-gray-600">({{ product.rating }})</span>
                            </div>
                            <p class="text-gray-500">{{ product.sub_name }}</p>
                        </div>
                        <div class="mt-1 flex justify-between">
                            <p class="text-gray-500"><span class="text-blue-800 font-bold">{{ product.sold_qty }}</span> Items Sold</p>
                            <p class="text-gray-500"><span class="text-red-800 font-bold">{{ product.available_qty }}</span> Items Left</p>
                        </div>
                    </div>
                    <div v-if="filteredProducts.length === 0" class="col-span-5">
                        <div class="text-center border py-1 border-[rgba(89,167,227,0.6)] bg-[rgba(89,167,227,0.2)] w-full rounded-md">
                            No Products to show
                        </div>
                    </div>
                </div>
                <div class="mt-10 flex items-center">
                    <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(products.current_page - 1, products.last_page)"><ChevronLeft /></button>
                        {{ products.current_page }}
                    <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(products.current_page + 1, products.last_page)"><ChevronRight /></button>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>
