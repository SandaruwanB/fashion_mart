<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { type CartItem, type SharedData, type User } from '@/types';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ShoppingCart } from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const dropdownOpen = ref(false);
const cartDropdownOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);
const dropdownRefCart = ref<HTMLElement | null>(null);
const searchInput = ref<HTMLInputElement | null>(null);
const page = usePage<SharedData>();
const user = page.props.auth.user as User;
const cartItems = page.props.cartItems as CartItem[];

function toggleCartDropdown() {
    cartDropdownOpen.value = !cartDropdownOpen.value;
}
function closeCartDropdown() {
    cartDropdownOpen.value = false;
}

function toggleDropdown() {
    dropdownOpen.value = !dropdownOpen.value;
}

function closeDropdown() {
    dropdownOpen.value = false;
}

function handleClickOutside(event: MouseEvent) {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target as Node)) {
        closeDropdown();
    }
    if (dropdownRefCart.value && !dropdownRefCart.value.contains(event.target as Node)) {
        closeCartDropdown();
    }
}

onMounted(() => {
    document.addEventListener('mousedown', handleClickOutside);
});
onBeforeUnmount(() => {
    document.removeEventListener('mousedown', handleClickOutside);
});

const form = useForm({
    search_string: '',
});

const searchProducts = () => {
    console.log(form);
};

const dropdownItems = [
    {
        name: 'My purchases',
        url: 'purchse.history',
        visible: true,
    },
    {
        name: 'Settings',
        url: 'user.profile',
        visible: true,
    },
];

const links = [
    {
        name: 'Home',
        url: 'home',
        show: true,
    },
    {
        name: 'Products',
        url: 'products',
        show: true,
    },
    {
        name: 'Services',
        url: 'services',
        show: true,
    },
    {
        name: 'About',
        url: 'about',
        show: true,
    },
    {
        name: 'Contact',
        url: 'contact',
        show: user ? false : true,
    },
];

function reloadCart() {
    router.reload({
        only: ['cartItems'],
    });
}

function removeItem(id: number) {
    router.delete(`/buyer/cart/remove/${id}`, {
        onSuccess: () => {
            console.log('cart item removed');
            reloadCart();
        },
    });
}
</script>

<template>
    <div class="fixed left-0 top-0 z-50 w-screen bg-gray-800 px-2 py-4 md:px-5 lg:px-8">
        <div class="flex w-full items-center justify-between">
            <div class="hidden items-center md:flex">
                <div class="hidden text-xl font-extrabold uppercase tracking-wider text-white lg:inline">Fashion Mart</div>
                <div class="ml-10 flex">
                    <div class="ml-5 text-lg" v-for="link in links" :key="link.name">
                        <div class="flex" v-if="link.show">
                            <Link class="text-[#dedede] hover:text-white" :href="route(link.url)">
                                {{ link.name }}
                            </Link>
                            <div class="ml-2 hidden font-semibold text-green-500 lg:inline-block">| | |</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center">
                <form @submit.prevent="searchProducts" class="mr-8 hidden md:flex">
                    <Input
                        class="rounded-md px-2 py-[7px]"
                        id="search_string"
                        ref="searchInput"
                        v-model="form.search_string"
                        type="text"
                        placeholder="Search"
                    />
                    <button
                        type="submit"
                        class="ml-2 rounded-md border-[1.5px] border-green-500 bg-transparent px-3 py-[7px] text-green-500 transition-all hover:bg-green-500 hover:text-white"
                    >
                        Search
                    </button>
                </form>

                <div class="relative mr-5 flex items-center" v-if="user">
                    <button
                        class="relative rounded-md border bg-transparent px-[7px] py-[7px] text-white hover:border-blue-400 hover:text-blue-400"
                        @click="toggleCartDropdown()"
                    >
                        <ShoppingCart :size="18" />
                        <span
                            v-if="cartItems.length > 0"
                            class="absolute -right-2 -top-2 rounded-full bg-red-600 px-1.5 py-0.5 text-xs leading-none text-white"
                        >
                            {{ cartItems.length }}
                        </span>
                    </button>
                    <transition name="fade">
                        <div
                            v-if="cartDropdownOpen"
                            ref="dropdownRefCart"
                            class="absolute right-0 top-10 z-50 w-72 rounded border border-gray-200 bg-white px-2 shadow-lg"
                        >
                            <div class="mb-3 flex items-center justify-between border-b pb-3">
                                <h2 class="text-lg font-semibold text-gray-800">Your Cart</h2>
                            </div>
                            <div v-if="cartItems.length > 0" class="max-h-72 space-y-4 overflow-y-auto pr-1">
                                <div
                                    v-for="item in cartItems"
                                    :key="item.id"
                                    class="flex items-start justify-between gap-4 border-b pb-3 last:border-none"
                                >
                                    <div class="h-14 w-14 flex-shrink-0 overflow-hidden rounded-md bg-gray-100">
                                        <img :src="item.image ?? ''" alt="Product" class="h-full w-full object-cover" />
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-sm font-medium text-gray-900">{{ item.name }}</h3>
                                        <p class="text-xs text-gray-500">Qty: {{ item.qty }}</p>
                                        <p class="text-xs text-gray-500">Rs.{{ item.price }}</p>
                                    </div>
                                    <div class="flex flex-col items-end gap-2 text-right">
                                        <span class="text-sm font-semibold text-gray-800">Rs. {{ item.qty * item.price }}</span>
                                        <button
                                            @click="removeItem(item.id)"
                                            class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="py-8 text-center text-sm text-gray-500">🛒 Your cart is empty.</div>
                            <div class="flex items-center justify-center border-t pt-4 pb-3">
                                <Link :href="route('buyer.cart.view')">View All</Link>
                            </div>
                        </div>
                    </transition>
                </div>

                <Link
                    v-if="!user"
                    :href="route('login')"
                    class="rounded-2xl bg-green-600 px-5 py-[7px] font-semibold uppercase tracking-wide text-white transition hover:bg-green-700"
                >
                    Login
                </Link>
                <div v-else class="relative flex items-center">
                    <button
                        @click="toggleDropdown"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-300 font-semibold text-gray-700"
                    >
                        {{ user.name.slice(0, 1).toUpperCase() }}
                    </button>
                    <transition name="fade">
                        <div
                            v-if="dropdownOpen"
                            ref="dropdownRef"
                            class="absolute right-0 top-10 z-50 w-44 rounded border border-gray-200 bg-white px-2 shadow-lg"
                        >
                            <div class="mb-2 border-b border-gray-700 pb-1">
                                <h1 class="text-md font-semibold">{{ user.name }}</h1>
                                <h1 class="text-sm text-gray-500">{{ user.email }}</h1>
                            </div>
                            <div v-for="dropdown in dropdownItems" :key="dropdown.name">
                                <Link
                                    v-if="dropdown.visible"
                                    :href="route(dropdown.url)"
                                    class="block px-4 py-1 text-sm text-gray-700 hover:bg-gray-200"
                                >
                                    {{ dropdown.name }}
                                </Link>
                            </div>
                            <Link
                                method="post"
                                :href="route('logout')"
                                as="button"
                                class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-200"
                            >
                                Sign out
                            </Link>
                        </div>
                    </transition>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.15s;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
