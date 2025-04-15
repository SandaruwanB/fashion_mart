<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Home Slider',
        href: 'admin/slider',
    },
];
</script>
<template>
    <Head title="Home Slider" />
    <AppLayout :breadcrumbs="breadcrumbs">

    </AppLayout>
</template>
