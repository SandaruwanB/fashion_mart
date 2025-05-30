<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { CategoryScale, Chart as ChartJS, Legend, LinearScale, LineElement, PointElement, Title, Tooltip } from 'chart.js';
import { Line } from 'vue-chartjs';

ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const stats = [
    { label: 'Total Sales Qty', value: '1,200' },
    { label: 'Total Sellers', value: '87' },
    { label: 'Total Buyers', value: '320' },
    { label: 'Total Products', value: '450' },
    { label: 'Total Testimonials', value: '76' },
    { label: 'Product Categories', value: '15' },
];


const chartData = {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [
        {
            label: 'Monthly Sales',
            data: [120, 190, 300, 250, 400, 320],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.3,
            fill: true,
        },
    ],
};

const userEngagementData = {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [
        {
            label: 'User Registrations',
            data: [50, 70, 90, 110, 130, 95],
            borderColor: 'rgb(153, 102, 255)',
            backgroundColor: 'rgba(153, 102, 255, 0.2)',
            tension: 0.3,
            fill: true,
        },
    ],
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'top' as const },
        title: {
            display: true,
            text: 'Monthly Sales Overview',
        },
    },
};

const userChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'top' as const },
        title: {
            display: true,
            text: 'User Engagement - Monthly Registrations',
        },
    },
};
</script>

<template>
    <Head title="Dashboard" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4">
            <div class="grid gap-4 md:grid-cols-3 lg:grid-cols-6">
                <div
                    v-for="(item, index) in stats"
                    :key="index"
                    class="rounded-xl border border-sidebar-border/70 bg-white p-4 shadow-sm dark:border-sidebar-border dark:bg-gray-800"
                >
                    <h3 class="text-sm text-gray-500 dark:text-gray-400">{{ item.label }}</h3>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ item.value }}</p>
                </div>
            </div>

            <div class="min-h-[400px] rounded-xl border border-sidebar-border/70 bg-white p-4 shadow-sm dark:border-sidebar-border dark:bg-gray-800">
                <Line :data="chartData" :options="chartOptions" />
            </div>

            <div class="min-h-[400px] rounded-xl border border-sidebar-border/70 bg-white p-4 shadow-sm dark:border-sidebar-border dark:bg-gray-800">
                <Line :data="userEngagementData" :options="userChartOptions" />
            </div>
        </div>
    </AppLayout>
</template>
