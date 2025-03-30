<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Contact Messages',
        href: 'admin/contacts',
    },
];
</script>
<template>
    <Head title="Contact messages" />
    <AppLayout :breadcrumbs="breadcrumbs">

    </AppLayout>
</template>
