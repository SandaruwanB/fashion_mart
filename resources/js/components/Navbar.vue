<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { type SharedData, type User } from '@/types';
import { ref } from 'vue';
import { ShoppingCart } from 'lucide-vue-next';

const searchInput = ref<HTMLInputElement | null>(null);
const isDropdownOpen = ref<boolean>(false);
const page = usePage<SharedData>();
const user = page.props.auth.user as User;
console.log(user);

const form = useForm({
    search_string: '',
});

const searchProducts = () => {
    console.log(form);
};

const changeDropdownState = () => {
    isDropdownOpen.value = !isDropdownOpen.value;
}

const dropdownItems = [
    {
        name : "My products",
        url : "seller.products",
        visible : user?.role?.name == 'seller'
    },{
        name : "My sales",
        url : "seller.products",
        visible : user?.role?.name == 'buyer',
    },{
        name : "My purchases",
        url : 'seller.products',
        visible : true
    },{
        name : "Settings",
        url : "user.profile",
        visible : true
    },
]

const links = [
    {
        name: 'Home',
        url: 'home',
        show: true,
    },{
        name: 'Products',
        url: 'products',
        show: true,
    },{
        name: 'Services',
        url: 'services',
        show: true
    },{
        name: 'About',
        url: 'about',
        show: true,
    },{
        name: 'Contact',
        url: 'contact',
        show: user ? false : true,
    },
];
</script>

<template>
    <div class="fixed z-50 left-0 top-0 w-screen bg-gray-800 px-2 md:px-5 lg:px-8 py-4">
        <div class="flex w-full items-baseline justify-between">
            <div class="hidden items-baseline md:flex">
                <div class="hidden text-xl font-extrabold uppercase tracking-wider text-white lg:inline">Fashion Mart</div>
                <div class="ml-10 flex">
                    <div class="ml-5 text-lg" v-for="link in links" v-bind:key="link.name">
                        <div class="flex" v-if="link.show">
                            <Link class="text-[#dedede] hover:text-white" :href="route(link.url)">{{ link.name }}</Link>
                            <div class="ml-2 font-semibold text-green-500 hidden lg:inline-block">| | |</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-baseline">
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
                        class="ml-2 rounded-md border-[1.5px] border-green-500 bg-transparent px-3 py-[7px] text-green-500 transition-all delay-75 ease-in-out hover:bg-green-500 hover:text-white"
                    >
                        Search
                    </button>
                </form>
                <div class="flex items-baseline">
                    <div class="relative h-full mr-5" >
                        <button class="bg-transparent text-white border px-[7px] py-[7px] rounded-md hover:border-blue-400 hover:text-blue-400" v-if="user">
                            <span><ShoppingCart :size="18" /></span>
                        </button>
                        <div class="px-1 bg-red-600 absolute top-[-10px] right-[-3px] rounded-lg text-white">2</div>
                    </div>
                    <Link
                        v-if="!user"
                        :href="route('login')"
                        class="rounded-2xl bg-green-600 px-5 py-[7px] font-semibold uppercase tracking-wide text-white transition-all delay-100 ease-in-out hover:bg-green-700"
                    >
                        Login</Link
                    >

                    <div v-else class="flex justify-center items-center relative">
                        <button v-on:click="changeDropdownState" type="button" class="bg-gray-200 px-2 py-2 rounded-lg shadow-lg font-bold tracking-wider">
                            {{ user.name.slice(0, 2).toUpperCase() }}
                        </button>
                        <div v-if="isDropdownOpen" class="pb-4 absolute top-10 right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black/5 focus:outline-hidden">
                            <div class="grid grid-cols-4 px-2 py-2 gap-2 border-b border-gray-400 mb-2">
                                <div class="flex justify-center items-center">
                                    <div class="bg-gray-400 px-2 py-2 rounded-lg text-white font-semibold">
                                        {{ user.name.slice(0, 2).toUpperCase() }}
                                    </div>
                                </div>
                                <div class="col-span-3">
                                    <h1 class="text-md font-semibold">{{ user.name }}</h1>
                                    <h1 class="text-sm text-gray-500">{{ user.email }}</h1>
                                </div>
                            </div>
                            <div v-for="dropdown in dropdownItems" v-bind:key="dropdown.name" class="relative">
                                <Link v-if="dropdown.visible" :href="route(dropdown.url)" class="block px-4 py-1 text-sm text-gray-700 hover:bg-gray-200 overflow-hidden">{{ dropdown.name }}</Link>
                            </div>
                            <Link method="post" :href="route('logout')" as="button" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-200">
                                Sign out
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
