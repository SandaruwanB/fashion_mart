<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import Navbar from '@/components/Navbar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { CreditCard, Wallet, Wallet2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    cartData: Array<{
        id: number;
        product: {
            name: string;
            price: number;
            images: string[];
            available_qty: number;
        };
        qty: number;
    }>;
}>();

const showPaymentModal = ref(false);
const selectedPaymentMethod = ref('');
const showCardForm = ref(false);
const isLoading = ref(false);
const paymentSuccess = ref(false);

const paymentMethods = [
    {
        key: 'card',
        label: 'Card Payment',
        description: 'Pay securely using your debit or credit card.',
        icon: CreditCard,
        disabled: false,
    },
    {
        key: 'cod',
        label: 'Cash on Delivery',
        description: '',
        icon: Wallet,
        disabled: true,
    },
    {
        key: 'koko',
        label: 'Koko Pay',
        description: '',
        icon: Wallet2,
        disabled: true,
    },
];

function selectPaymentMethod(method: string) {
    selectedPaymentMethod.value = method;
}

const cart = ref(
    props.cartData.map((item) => ({
        ...item,
        product: { ...item.product },
    })),
);

const subtotal = computed(() => cart.value.reduce((total, item) => total + item.qty * item.product.price, 0));

function increaseQty(index: number, id:number) {
    const item = cart.value[index];
    if (item.qty < item.product.available_qty) {
        item.qty++;
        updateQty(id, index);
    }
}

function decreaseQty(index: number, id:number) {
    if (cart.value[index].qty > 1) {
        cart.value[index].qty--;
        updateQty(id, index);
    }
}

function updateQty (id:number, lineIndex:number){
    const qty = cart.value[lineIndex].qty;
    router.put(`/cart/value/${id}`, {
        qty : qty
    });
}

function reloadCart() {
    router.reload({
        only: ['cartItems'],
    });
}

function removeItem(index: number, id: number) {
    cart.value.splice(index, 1);
    router.delete(`/buyer/cart/remove/${id}`, {
        onSuccess: () => {
            console.log('cart item removed');
            reloadCart();
        },
    });
}

const cardForm = ref({
    name: '',
    number: '',
    expiry: '',
    cvv: '',
});

function proceedPayment() {
    if (selectedPaymentMethod.value === 'card') {
        showPaymentModal.value = false;
        showCardForm.value = true;
    } else {
        alert(`${selectedPaymentMethod.value} is currently unavailable.`);
    }
}

function submitCardPayment() {
    if (
        !cardForm.value.name ||
        !cardForm.value.number.match(/^\d{16}$/) ||
        !cardForm.value.expiry.match(/^(0[1-9]|1[0-2])\/\d{2}$/) ||
        !cardForm.value.cvv.match(/^\d{3}$/)
    ) {
        alert('Please enter valid card details.');
        return;
    }

    isLoading.value = true;

    router.put('/cart/validate',{});

    setTimeout(() => {
        isLoading.value = false;
        showCardForm.value = false;
        paymentSuccess.value = true;
        cart.value = [];
    }, 2000);
}
</script>

<template>
    <Head title="Your Cart" />
    <Navbar />

    <div class="min-h-screen bg-gray-100 p-6">
        <div class="mx-auto mt-32 max-w-6xl">
            <h2 class="mb-6 text-3xl font-bold">Your Shopping Cart</h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div v-if="cart.length === 0" class="col-span-2 py-20 text-center text-gray-600">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 7h11L17 13M9 21a1 1 0 100-2 1 1 0 000 2zm6 0a1 1 0 100-2 1 1 0 000 2z"
                        />
                    </svg>
                    <h2 class="mt-4 text-xl font-semibold">Your cart is empty</h2>
                    <p class="mt-1 text-sm">Looks like you haven't added anything yet.</p>
                    <Link href="/products" class="mt-6 inline-block rounded bg-green-600 px-6 py-2 text-white hover:bg-green-700">Shop Now</Link>
                </div>
                <div v-else class="space-y-4 md:col-span-2">
                    <div v-for="(item, index) in cart" :key="index" class="flex items-center rounded-lg bg-white p-4 shadow">
                        <img :src="item.product.images[0] ?? ''" alt="item.product.name" class="h-24 w-24 rounded-lg object-cover" />
                        <div class="ml-4 flex-1">
                            <h4 class="text-lg font-semibold">{{ item.product.name }}</h4>
                            <p class="text-gray-500">Rs. {{ item.product.price.toFixed(2) }}</p>
                            <div class="mt-2 flex items-center gap-2">
                                <button @click="decreaseQty(index, item.id)" class="rounded bg-gray-200 px-2 py-1">-</button>
                                <input type="text" v-model.number="item.qty" class="w-12 rounded border text-center" />
                                <button
                                    @click="increaseQty(index, item.id)"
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
                    <button
                        @click="showPaymentModal = true"
                        class="mt-6 w-full rounded-lg bg-green-600 py-3 font-semibold text-white hover:bg-green-700"
                    >
                        Proceed to Checkout
                    </button>
                </div>

                <div v-if="showPaymentModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="animate-fade-in w-11/12 max-w-md rounded-xl bg-white p-6 shadow-xl">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-xl font-bold text-gray-800">Choose Payment Method</h2>
                            <button @click="showPaymentModal = false" class="text-2xl text-gray-500 hover:text-black">&times;</button>
                        </div>

                        <div class="space-y-4">
                            <div
                                v-for="method in paymentMethods"
                                :key="method.key"
                                @click="!method.disabled && selectPaymentMethod(method.key)"
                                :class="[
                                    'relative rounded-lg border px-4 py-3 transition',
                                    method.disabled
                                        ? 'cursor-not-allowed border-gray-300 bg-gray-100 text-gray-400'
                                        : selectedPaymentMethod === method.key
                                          ? 'cursor-pointer border-green-600 bg-green-50'
                                          : 'cursor-pointer border-gray-300 hover:border-green-500',
                                ]"
                            >
                                <h3 class="flex items-center gap-2 text-lg font-medium">
                                    <component :is="method.icon" class="h-5 w-5" /> {{ method.label }}
                                </h3>
                                <p class="mt-1 text-sm" :class="method.disabled ? 'text-red-500' : 'text-gray-500'">
                                    {{ method.disabled ? 'Currently not available' : method.description }}
                                </p>
                                <div v-if="method.disabled" class="absolute right-2 top-2 rounded bg-red-100 px-2 py-0.5 text-xs text-red-700">
                                    Unavailable
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button @click="showPaymentModal = false" class="px-4 py-2 text-gray-600 hover:text-black">Cancel</button>
                            <button
                                @click="proceedPayment"
                                class="rounded-md bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700"
                                :disabled="!selectedPaymentMethod"
                            >
                                Continue
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="showCardForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="animate-fade-in w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
                        <h2 class="mb-4 text-xl font-bold text-gray-800">Card Payment</h2>

                        <div class="space-y-4">
                            <input v-model="cardForm.name" type="text" placeholder="Cardholder Name" class="w-full rounded border p-2" />
                            <input v-model="cardForm.number" type="text" maxlength="16" placeholder="Card Number" class="w-full rounded border p-2" />
                            <div class="flex gap-4">
                                <input v-model="cardForm.expiry" type="text" maxlength="5" placeholder="MM/YY" class="w-1/2 rounded border p-2" />
                                <input v-model="cardForm.cvv" type="text" maxlength="3" placeholder="CVV" class="w-1/2 rounded border p-2" />
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button @click="showCardForm = false" class="px-4 py-2 text-gray-600">Cancel</button>
                            <button
                                @click="submitCardPayment"
                                class="flex items-center rounded-md bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700"
                                :disabled="isLoading"
                            >
                                <span v-if="isLoading" class="mr-2 h-5 w-5 animate-spin rounded-full border-t-2 border-solid border-white"></span>
                                <span>{{ isLoading ? 'Processing...' : 'Pay Now' }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div v-if="paymentSuccess" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="animate-fade-in w-full max-w-sm rounded-xl bg-white p-6 text-center shadow-xl">
                        <h2 class="mb-4 text-2xl font-bold text-green-600">Payment Successful</h2>
                        <p class="mb-6 text-gray-700">Thank you! Your order has been placed.</p>
                        <button @click="paymentSuccess = false" class="rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>
