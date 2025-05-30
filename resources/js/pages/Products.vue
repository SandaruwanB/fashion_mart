<script setup lang="ts">
import CategorySlide from '@/components/CategorySlide.vue';
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import { type SharedData, type User } from '@/types';
import { Head, router, usePage, Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Search } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage<SharedData>();
const user = page.props.auth.user as User;

const props = defineProps<{
    categs: Array<{
        id: number;
        name: string;
        type: string;
        image: string;
    }>;
    products: {
        total: number;
        per_page: number;
        current_page: number;
        last_page: number;
        data: Array<{
            id: number;
            name: string;
            sub_name: string;
            available_qty: number;
            sold_qty: number;
            rating: number;
            price: number;
            images: string[];
        }>;
    };
}>();

const showModal = ref(false);
const selectedProduct = ref(null);
const selectedQty = ref(1);
const showLoginModal = ref(false);

function openLoginModal() {
    showLoginModal.value = true;
}

function openQtyModal(id: any) {
    if (!user){
        openLoginModal();
    } else{
        selectedProduct.value = id;
        selectedQty.value = 1;
        showModal.value = true;
    }
}

function addToCart() {
    if (!selectedProduct.value || selectedQty.value < 1) return;

    router.post(
        '/cart/add',
        {
            product_id: selectedProduct.value,
            qty: selectedQty.value,
        },
        {
            onSuccess: () => {
                showModal.value = false;
                alert('Product added to cart!');
            },
        },
    );
}

const search = ref('');

const filteredProducts = computed(() => props.products.data.filter((product) => product.name.toLowerCase().includes(search.value.toLowerCase())));

const goToPage = (page: number, max_pages: number) => {
    if (page > 0 && page <= max_pages) {
        router.get(`/products?page=${page}`);
    }
};
</script>
<template>
    <Head title="Products" />
    <Navbar />
    <div class="container mx-auto mt-20 overflow-hidden py-10">
        <div class="overflow-hidden">
            <h1 class="text-md font-semibold tracking-wide text-gray-700 md:text-lg">Categories</h1>
            <div class="w-full bg-green-400 py-[1px]"></div>
        </div>
        <div class="w-full overflow-hidden">
            <CategorySlide :categs="categs" />
        </div>
        <div class="mt-5 grid grid-cols-5 gap-4">
            <div class="text-center">
                <div class="rounded-sm border border-gray-300">
                    <h1 class="mt-2 text-lg font-semibold text-gray-500">Filters</h1>
                    <div class="mt-10 px-5 pb-10">
                        <div class="pb-2 text-start">
                            <input id="available_products" type="checkbox" />
                            <label for="available_products" class="ml-2 text-gray-700">Available Products</label>
                        </div>
                        <div class="pb-2 text-start">
                            <input id="price_range" type="checkbox" />
                            <label for="price_range" class="ml-2 text-gray-700">Price Range</label>
                        </div>
                        <div class="pb-2 text-start">
                            <input id="top_rated" type="checkbox" />
                            <label for="top_rated" class="ml-2 text-gray-700">Top Rated</label>
                        </div>
                        <div class="pb-2 text-start">
                            <input id="seller" type="checkbox" />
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
                        <input type="text" class="rounded-md border border-gray-600 py-1 pl-8" placeholder="Search..." v-model="search" />
                        <div class="absolute left-1 top-1">
                            <Search />
                        </div>
                    </div>
                </div>
                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3 lg:grid-cols-5">
                    <div v-for="product in filteredProducts" :key="product.id" class="bg-white p-2 shadow">
                        <img :src="product.images[0]" class="mx-auto h-40 rounded-sm object-cover" alt="product" />
                        <div class="mt-2 flex justify-between">
                            <h1 class="text-lg font-bold">{{ product.name }}</h1>
                            <h1 class="font-bold text-green-500">{{ product.price }} LKR</h1>
                        </div>
                        <div>
                            <div class="mb-2 flex items-start">
                                <span v-for="i in 5" :key="i" class="text-xl text-yellow-800">
                                    {{ i <= product.rating ? '★' : '☆' }}
                                </span>
                                <span class="ml-2 text-lg text-gray-600">({{ product.rating }})</span>
                            </div>
                            <p class="text-gray-500">{{ product.sub_name }}</p>
                        </div>
                        <div class="mt-1 flex justify-between">
                            <p class="text-gray-500">
                                <span class="font-bold text-blue-800">{{ product.sold_qty }}</span> Items Sold
                            </p>
                            <p class="text-gray-500">
                                <span class="font-bold text-red-800">{{ product.available_qty }}</span> Items Left
                            </p>
                        </div>
                        <div class="mt-4">
                            <button @click="openQtyModal(product.id)" class="w-full rounded bg-green-600 py-2 text-white hover:bg-green-700">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <div v-if="filteredProducts.length === 0" class="col-span-5">
                        <div class="w-full rounded-md border border-[rgba(89,167,227,0.6)] bg-[rgba(89,167,227,0.2)] py-1 text-center">
                            No Products to show
                        </div>
                    </div>
                </div>
                <div class="mt-10 flex items-center">
                    <button
                        class="mr-3 rounded-md bg-gray-800 px-1 py-1 text-white hover:bg-gray-950"
                        @click="goToPage(products.current_page - 1, products.last_page)"
                    >
                        <ChevronLeft />
                    </button>
                    {{ products.current_page }}
                    <button
                        class="ml-3 rounded-md bg-gray-800 px-1 py-1 text-white hover:bg-gray-950"
                        @click="goToPage(products.current_page + 1, products.last_page)"
                    >
                        <ChevronRight />
                    </button>
                </div>
                <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
                    <div class="w-96 rounded bg-white p-6 shadow-md">
                        <h2 class="mb-4 text-xl font-semibold">Enter Quantity</h2>
                        <input type="number" v-model.number="selectedQty" min="1" class="mb-4 w-full rounded border p-2" placeholder="Quantity" />
                        <div class="flex justify-end gap-2">
                            <button @click="showModal = false" class="px-4 py-2 text-gray-600 hover:text-black">Cancel</button>
                            <button @click="addToCart" class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">Add</button>
                        </div>
                    </div>
                </div>
                <div v-if="showLoginModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="animate-fade-in w-11/12 max-w-sm rounded-xl bg-white p-6 shadow-lg">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-xl font-semibold text-gray-800">Login Required</h2>
                            <button @click="showLoginModal = false" class="text-2xl leading-none text-gray-500 hover:text-black">&times;</button>
                        </div>
                        <p class="mb-6 text-gray-600">Please log in to add items to your cart.</p>
                        <div class="flex justify-end gap-3">
                            <button @click="showLoginModal = false" class="px-4 py-2 text-gray-600 hover:text-black">Cancel</button>
                            <Link href="/login" class="rounded-md bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700"> Login </Link>
                        </div>
                        <div class="flex justify-center mt-3">
                            <h3 class="text-gray-700">Don't have an account? <Link class="text-blue-800 hover:underline ml-2" href="/register">Register</Link> </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>
