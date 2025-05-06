<script setup lang="ts">
    import { Head, router } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';
    import { ref } from 'vue';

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
                description : string,
                available_qty : number | null,
                sold_qty : number | null,
                rating : number | null,
                price : number,
                colors : Array<[]>,
                images : Array<[]>,
            }>,
        },
        filters?: {
            search?: string
        }
    }>();

    const search = ref(props.filters?.search || '');
    const searchProducts = ()=>{
        router.get(route('seller.products'), {search : search.value}, {
            preserveState : true,
            replace : true
        });
    }

    const starsCount = 5;
</script>
<template>
    <Head title="My products" />
    <Navbar />
    <div class="container mx-auto py-10 min-h-[70vh] overflow-hidden mt-20">
        <div class="overflow-hidden">
            <h1 class="text-gray-700 text-md md:text-lg font-semibold tracking-wide">My Products</h1>
            <div class="w-full py-[1px] bg-green-400"></div>
        </div>
        <div class="mt-10 mb-10">
            <div class="flex justify-between items-baseline">
                <button class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-800">Create New Product</button>
                <div class="flex items-baseline">
                    <input v-model="search" @change="searchProducts" class="bg-gray-200 py-1 px-2 border rounded-md outline-none" type="text" placeholder="Search..">
                    <h1 class="ml-5">{{ products.data.length }} / {{ products.total }}</h1>
                </div>
            </div>

            <div class="mt-4" v-if="products.data.length > 0">
                <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    <div v-for="product in products.data" :key="product.id">
                        <!-- <img :src="product.images[0]" class="rounded-sm" alt="product"> -->
                        <div class="flex justify-between mt-2">
                            <h1 class="font-bold text-lg">{{ product.name }}</h1>
                            <h1 class="text-green-500 font-bold">{{ product.price }} LKR</h1>
                        </div>
                        <div>
                            <div class="text-yellow-500">
                                <v-icon v-for="n in starsCount" :key="n" name="fa-star" scale="1.2" />
                            </div>
                            <p class="text-gray-500">{{ product.description }}</p>
                        </div>
                        <div class="mt-1 flex justify-between">
                            <p class="text-gray-500"><span class="text-blue-800 font-bold">{{ product.sold_qty }}</span> Items Sold</p>
                            <p class="text-gray-500"><span class="text-red-800 font-bold">{{ product.available_qty }}</span> Items Left</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6" v-else>
                <div class="text-center bg-[rgba(89,167,227,0.2)] border border-[rgba(89,167,227,0.6)] py-2 rounded-lg">No products to show</div>
            </div>
        </div>
    </div>
    <Footer />
</template>
