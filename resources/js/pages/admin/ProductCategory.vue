<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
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

    </AppLayout>
</template>
