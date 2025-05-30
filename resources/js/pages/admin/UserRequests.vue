<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { ChevronLeft, ChevronRight, Trash2, Check } from 'lucide-vue-next';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User Requests',
        href: 'admin/requests',
    },
];

const search = ref('');

defineProps<{
    requests : {
        total : number,
        per_page : number,
        current_page : number,
        last_page : number,
        data : Array<{
            id : number,
            nic : string,
            contact : string,
            address : string,
            status : boolean,
            buyer : {
                name : string
            }
        }>
    }
}>();

watch(search, (newSearch) => {
    router.get(route('admin.requests'), { search: newSearch }, {
        preserveState: true,
        replace: true,
    });
});

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/contacts?page=${page}`);
    }
}

const approve = (id:number)=>{
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#d1d1d1",
        confirmButtonText: "Yes, approve it!"
    }).then((result) => {
        if (result.isConfirmed) {
            router.put(`/admin/requests/approve/${id}`,{}, {
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Approved!",
                        text: "Buyer request has been aproved.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

const remove = (id:number)=>{
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#d1d1d1",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/requests/${id}`,{
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Approved!",
                        text: "Buyer request has been removed.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

</script>
<template>
    <Head title="User Requests" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-10">
            <div class="flex justify-between">
                <div>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search user requests..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                </div>
                <div></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400 px-2">
                        <th class="text-start py-2">Buyer</th>
                        <th class="text-start py-2">NIC</th>
                        <th class="text-start py-2">Contact</th>
                        <th class="py-2 text-start">Address</th>
                        <th class="py-2 text-center">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody v-if="requests.data.length > 0">
                    <tr v-for="request in requests.data" v-bind:key="request.id" class="bg-gray-100 hover:bg-gray-200">
                        <td class="text-start py-2">{{ request.buyer.name }}</td>
                        <td class="text-start py-2">{{ request.nic }}</td>
                        <td class="text-start py-2">{{ request.contact }}</td>
                        <td class="text-start py-2">{{ request.address }}</td>
                        <td class="text-center py-2"><span class="bg-green-600 text-white px-1 py-1 rounded-lg" v-if="request.status">Approved</span><span class="bg-yellow-600 text-white px-1 py-1 rounded-lg" v-else>Not approved</span></td>
                        <td>
                            <button @click="approve(request.id)" v-if="!request.status" class="ml-[4px] px-[2px] py-[1px] border border-green-600 rounded-md text-green-600 hover:bg-[rgba(25,90,23,0.2)]"><Check /></button>
                            <button @click="remove(request.id)" class="ml-[4px] px-[2px] py-[1px] border border-red-600 rounded-md text-red-600 hover:bg-[rgba(255,0,0,0.2)]"><Trash2 /></button>
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr class="bg-gray-100 hover:bg-gray-200">
                        <td class="text-center py-2" colspan="6">No requests found</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(requests.current_page - 1, requests.last_page)"><ChevronLeft /></button>
                {{ requests.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(requests.current_page + 1, requests.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </AppLayout>
</template>
