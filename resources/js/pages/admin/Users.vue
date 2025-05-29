<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Trash2, ChevronLeft, ChevronRight, Pencil } from 'lucide-vue-next';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: '/users',
    },
];

defineProps<{
    users : {
        total : number;
        per_page : number;
        current_page : number;
        last_page : number;
        data : Array<{
            id : number,
            name : string,
            email : string,
            role : {
                name : string
            }
        }>
    }
}>();

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/contacts?page=${page}`);
    }
}

const removeUser = (id: number)=>{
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
            router.delete(`/admin/users/${id}`, {
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Deleted!",
                        text: "User account has been deleted.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

const editUser = (id:number)=>{
    return router.visit(route('users.view', {id}));
}


</script>
<template>
    <Head title="Users" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-8">
            <div class="flex justify-between">
                <div><Link href="/admin/users/add" class="bg-green-700 text-white px-3 py-2 rounded-md hover:bg-green-800">Create</Link></div>
                <div><span class="font-semibold text-lg">{{ users.current_page }}</span><span class="text-xl"> / </span><span class="font-semibold text-lg">{{ users.last_page }}</span></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400">
                        <th class="text-center py-2">#</th>
                        <th class="text-center py-2">Name</th>
                        <th class="py-2">Email address</th>
                        <th class="text-center py-2">Account type</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody v-if="users.data.length > 0">
                    <tr v-for="(user, index) in users.data" :key="user.id" class="bg-gray-100 hover:bg-gray-200">
                        <td class="text-center py-2 cursor-pointer">{{ index + 1 }}</td>
                        <td class="text-center py-2 cursor-pointer">{{ user.name }}</td>
                        <td class="text-center py-2 cursor-pointer">{{ user.email }}</td>
                        <td class="text-center py-2 cursor-pointer">
                            <p v-if="user.role.name == 'admin'" class="bg-blue-900 text-white px-1 inline rounded-md" >Admin</p>
                            <p v-else-if="user.role.name == 'buyer'" class="bg-green-900 text-white px-1 inline rounded-md" >Buyer</p>
                            <p v-else class="bg-orange-900 text-white px-1 inline rounded-md" >Seller</p>
                        </td>
                        <td class="text-center py-2">
                            <button @click="editUser(user.id)" class="border border-blue-600 px-[2px] py-[2px] rounded-md mr-3 text-blue-600 hover:bg-[rgba(0,0,255,0.2)]"><Pencil /></button>
                            <button @click="removeUser(user.id)" class="px-[2px] py-[2px] border border-red-600 rounded-md text-red-600 hover:bg-[rgba(255,0,0,0.2)]"><Trash2 /></button>
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr>
                        <td class="text-center py-2" colspan="5">No users to show</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(users.current_page - 1, users.last_page)"><ChevronLeft /></button>
                {{ users.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(users.current_page + 1, users.last_page)"><ChevronRight /></button>
            </div>
        </div>

    </AppLayout>
</template>
