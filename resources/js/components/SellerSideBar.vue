<script lang="ts" setup>
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, ShoppingBasket, ShoppingBag } from 'lucide-vue-next';

const links = [{
        name : 'Dashboard',
        url : 'seller.dashboard',
        icon : LayoutDashboard
    },{
        name : 'My products',
        url : 'seller.products',
        icon : ShoppingBasket
    },{
        name : 'My Sales',
        url : 'seller.orders',
        icon : ShoppingBag
    }
]
</script>

<template>
    <aside class="flex h-screen w-64 flex-col border-r border-gray-200 bg-white">
        <div class="border-b border-gray-200 p-6">
            <h2 class="text-2xl font-bold text-gray-800">Seller Dashboard</h2>
        </div>
        <nav class="flex-1 p-4">
            <ul class="space-y-2">
                <li v-for="link in links" v-bind:key="link.name">
                    <Link :href="route(link.url)" class="flex items-center rounded px-4 py-2 text-gray-700 hover:bg-gray-100">
                        <component :is="link.icon" class="mr-2 h-5 w-5 text-gray-500" />
                        {{ link.name }}
                    </Link>
                </li>
            </ul>
        </nav>
    </aside>
</template>
