<script setup lang="ts">
    import { Head } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';
    import CategorySlide from "@/components/CategorySlide.vue";
    import { Search } from 'lucide-vue-next';

    defineProps<{
        categs : Array<{
            id : number,
            name : string,
            type : string,
            image : string
        }>
    }>();

    const starsCount = 5;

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
                        <input type="text" class="border border-gray-600 pl-8 py-1 rounded-md" placeholder="Search...">
                        <div class="absolute top-1 left-1">
                            <Search />
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-5 gap-4 mt-5">
                    <div v-if="categs.length > 0">
                        <div v-for="categ in categs" :key="categ.id">
                            <img :src="categ.image" class="rounded-sm" alt="product">
                            <div class="flex justify-between mt-2">
                                <h1 class="font-bold text-lg">{{ categ.name }}</h1>
                                <h1 class="text-green-500 font-bold">2800.00 LKR</h1>
                            </div>
                            <div>
                                <div class="text-yellow-500">
                                    <v-icon v-for="n in starsCount" :key="n" name="fa-star" scale="1.2" />
                                </div>
                                <p class="text-gray-500">{{ categ.type }}</p>
                            </div>
                            <div class="mt-1 flex justify-between">
                                <p class="text-gray-500"><span class="text-blue-800 font-bold">20</span> Items Sold</p>
                                <p class="text-gray-500"><span class="text-red-800 font-bold">2</span> Items Left</p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="col-span-5">
                        <div class="text-center border py-1 border-[rgba(89,167,227,0.6)] bg-[rgba(89,167,227,0.2)] w-full rounded-md">
                            No Products to show
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>
