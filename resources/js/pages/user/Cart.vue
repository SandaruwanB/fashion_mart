<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    cartData: Array<{
        id : number,
        product: {
            name: string;
            price: number;
            images: string[];
            available_qty: number;
        };
        qty: number;
    }>;
}>();

const cart = ref(
    props.cartData.map((item) => ({
        ...item,
        product: { ...item.product },
    })),
);

const subtotal = computed(() => cart.value.reduce((total, item) => total + item.qty * item.product.price, 0));

function increaseQty(index: number) {
    const item = cart.value[index];
    if (item.qty < item.product.available_qty) {
        item.qty++;
    }
}

function decreaseQty(index: number) {
    if (cart.value[index].qty > 1) {
        cart.value[index].qty--;
    }
}

function reloadCart() {
    router.reload({
        only: ['cartItems'],
    });
}

function removeItem(index: number, id:number) {
    cart.value.splice(index, 1);
    router.delete(`/buyer/cart/remove/${id}`, {
        onSuccess: () => {
            console.log('cart item removed');
            reloadCart();
        },
    });
}
</script>

<template>
    <Head title="Your Cart" />
    <Navbar />

    <div class="min-h-screen bg-gray-100 p-6">
        <div class="mx-auto mt-32 max-w-6xl">
            <h2 class="mb-6 text-3xl font-bold">Your Shopping Cart</h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div v-if="cart.length === 0" class="text-center py-20 text-gray-600 col-span-2">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7h11L17 13M9 21a1 1 0 100-2 1 1 0 000 2zm6 0a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                    <h2 class="mt-4 text-xl font-semibold">Your cart is empty</h2>
                    <p class="text-sm mt-1">Looks like you haven’t added anything yet.</p>
                    <Link href="/products" class="mt-6 inline-block rounded bg-green-600 px-6 py-2 text-white hover:bg-green-700">Shop Now</Link>
                </div>
                <div v-else class="space-y-4 md:col-span-2">
                    <div v-for="(item, index) in cart" :key="index" class="flex items-center rounded-lg bg-white p-4 shadow">
                        <img :src="item.product.images[0] ?? ''" alt="item.product.name" class="h-24 w-24 rounded-lg object-cover" />
                        <div class="ml-4 flex-1">
                            <h4 class="text-lg font-semibold">{{ item.product.name }}</h4>
                            <p class="text-gray-500">Rs. {{ item.product.price.toFixed(2) }}</p>
                            <div class="mt-2 flex items-center gap-2">
                                <button @click="decreaseQty(index)" class="rounded bg-gray-200 px-2 py-1">-</button>
                                <input type="text" v-model.number="item.qty" class="w-12 rounded border text-center" />
                                <button
                                    @click="increaseQty(index)"
                                    :disabled="item.qty >= item.product.available_qty"
                                    class="rounded bg-gray-200 px-2 py-1 disabled:opacity-50"
                                >
                                    +
                                </button>
                                <button @click="removeItem(index, item.id)" class="ml-4 text-sm text-red-500 hover:underline">Remove</button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Available: {{ item.product.available_qty }}</p>
                        </div>
                        <div class="w-24 text-right">
                            <p class="font-semibold">Rs. {{ (item.qty * item.product.price).toFixed(2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="mb-4 text-xl font-semibold">Summary</h3>
                    <p class="mb-2 flex justify-between">
                        <span>Subtotal:</span>
                        <span>Rs. {{ subtotal.toFixed(2) }}</span>
                    </p>
                    <p class="flex justify-between text-lg font-bold">
                        <span>Total:</span>
                        <span>Rs. {{ subtotal.toFixed(2) }}</span>
                    </p>
                    <button class="mt-6 w-full rounded-lg bg-green-600 py-3 font-semibold text-white hover:bg-green-700">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>
