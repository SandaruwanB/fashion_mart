<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import PlaceholderPattern from '../../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Product Categories',
        href: 'admin/product/category',
    },
];
</script>
<template>
    <Head title="Product Category" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-8">
            <div class="flex justify-between">
                <div><Link href="/admin/product/category/add" class="bg-green-700 text-white px-3 py-2 rounded-md hover:bg-green-800">Create</Link></div>
                <div><span class="font-semibold text-lg"></span><span class="text-xl"> / </span><span class="font-semibold text-lg"></span></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400">
                        <th class="text-center py-2">#</th>
                        <th class="text-center py-2">Category Name</th>
                        <th class="py-2">Email address</th>
                        <th class="text-center py-2">Account type</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
