<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Testimonials',
        href: 'admin/testimonials',
    },
];
</script>
<template>
    <Head title="Testimonials" />
    <AppLayout :breadcrumbs="breadcrumbs">

    </AppLayout>
</template>
