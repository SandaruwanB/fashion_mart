<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User Requests',
        href: 'admin/requests',
    },
];
</script>
<template>
    <Head title="User Requests" />
    <AppLayout :breadcrumbs="breadcrumbs">

    </AppLayout>
</template>
