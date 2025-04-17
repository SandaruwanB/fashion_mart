<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { type SharedData, type User } from '@/types';
import { ref } from 'vue';

const searchInput = ref<HTMLInputElement | null>(null);
const page = usePage<SharedData>();
const user = page.props.auth.user as User;
console.log(user);

const form = useForm({
    search_string: '',
});

const searchProducts = () => {
    console.log(form);
};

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
        show: true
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
</script>

<template>
    <div class="fixed z-50 left-0 top-0 w-screen bg-gray-800 px-2 md:px-5 lg:px-8 py-4">
        <div class="flex w-full items-baseline justify-between">
            <div class="hidden items-baseline md:flex">
                <div class="hidden text-xl font-extrabold uppercase tracking-wider text-white lg:inline">Fashion Mart</div>
                <div class="ml-10 flex">
                    <div class="ml-5 text-lg" v-for="link in links">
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
                <Link
                    v-if="!user"
                    :href="route('login')"
                    class="rounded-2xl bg-green-600 px-5 py-[7px] font-semibold uppercase tracking-wide text-white transition-all delay-100 ease-in-out hover:bg-green-700"
                >
                    Login</Link
                >
                <div v-else class="flex justify-center items-center">
                    <div class="bg-white p-2 rounded-full">
                        {{ user.name }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
