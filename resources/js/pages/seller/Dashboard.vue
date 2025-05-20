<script lang="ts" setup>
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const props = defineProps<{
    totalProducts: number,
    totalEarnings: number,
    totalOrders: number,
    monthlySales: Record<string, number>
}>();

const chartRef = ref<HTMLCanvasElement | null>(null);

onMounted(() => {
    if (chartRef.value) {
        new Chart(chartRef.value, {
            type: 'bar',
            data: {
                labels: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ],
                datasets: [{
                    label: 'Monthly Sales',
                    data: Array.from({length: 12}, (_, i) => props.monthlySales[(i+1).toString()] || 0),
                    backgroundColor: 'rgba(99, 102, 241, 0.7)',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
});
</script>

<template>
    <Head title="Dashboard" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <SellerSideBar class="hidden md:fixed md:inset-y-0 md:left-0 md:block md:w-64 md:h-screen" />
        <div class="flex-1 p-4 md:p-8 md:ml-64 overflow-y-auto h-screen">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <h1 class="text-2xl font-bold text-gray-700">Dashboard</h1>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-indigo-100 to-indigo-200 rounded shadow p-6 flex flex-col items-center hover:scale-105 transition">
                    <Package class="w-10 h-10 text-indigo-600 mb-2" />
                    <span class="text-gray-600 font-semibold">Total Products</span>
                    <span class="text-3xl font-bold text-indigo-700 mt-1">{{ props.totalProducts }}</span>
                </div>
                <div class="bg-gradient-to-br from-green-100 to-green-200 rounded shadow p-6 flex flex-col items-center hover:scale-105 transition">
                    <DollarSign class="w-10 h-10 text-green-600 mb-2" />
                    <span class="text-gray-600 font-semibold">Total Earnings</span>
                    <span class="text-3xl font-bold text-green-700 mt-1">Rs. {{ props.totalEarnings }}</span>
                </div>
                <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded shadow p-6 flex flex-col items-center hover:scale-105 transition">
                    <ShoppingCart class="w-10 h-10 text-blue-600 mb-2" />
                    <span class="text-gray-600 font-semibold">Total Orders</span>
                    <span class="text-3xl font-bold text-blue-700 mt-1">{{ props.totalOrders }}</span>
                </div>
            </div>
            <div class="bg-white rounded shadow p-6 mt-8">
                <h2 class="text-xl font-bold mb-4 text-gray-700">Monthly Sales</h2>
                <canvas ref="chartRef" height="100"></canvas>
            </div>
        </div>
    </div>
</template>
