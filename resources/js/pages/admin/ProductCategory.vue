<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Trash2, ChevronLeft, ChevronRight, Pencil } from 'lucide-vue-next';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Product Categories',
        href: 'admin/product/category',
    },
];

defineProps<{
    categs : {
        total : number,
        per_page : number,
        current_page : number,
        last_page : number,
        data : Array<{
            id : number,
            name : string,
            type : string,
            image : string
        }>
    }
}>();

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/product/category?page=${page}`);
    }
}

const deleteItem = (id:number)=>{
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
            router.delete(`/admin/product/category/${id}`, {
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Removed!",
                        text: "Product category has been deleted.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

const editCategory = (id:number)=>{
    return router.visit(route('categ.edit', {id}));
}


</script>
<template>
    <Head title="Product Category" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-8">
            <div class="flex justify-between">
                <div><Link href="/admin/product/category/add" class="bg-green-700 text-white px-3 py-2 rounded-md hover:bg-green-800">Create</Link></div>
                <div><span class="font-semibold text-lg"></span><span class="text-xl">{{ categs.current_page }} / {{ categs.last_page }}</span><span class="font-semibold text-lg"></span></div>
            </div>
            <div class="mt-10 w-full">
                <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    <div v-if="categs.data.length > 0" v-for="categ in categs.data" :key="categ.id">
                        <div class="max-w-sm rounded overflow-hidden shadow-lg">
                            <img class="w-full " :src="categ.image" alt="Sunset in the mountains">
                            <div class="px-6 py-4">
                                <div class="font-bold text-xl">{{ categ.name }}</div>
                                <p class="text-gray-700 w-44 truncate text-sm">
                                    {{ categ.type }}
                                </p>
                            </div>
                            <div class="flex justify-end px-5 mb-4">
                                <button @click="editCategory(categ.id)" class="border border-blue-600 px-[2px] py-[1px] rounded-md text-blue-600 hover:bg-[rgba(0,0,255,0.2)]" ><Pencil width="18" /></button>
                                <button @click="deleteItem(categ.id)" class="ml-[4px] px-[2px] py-[1px] border border-red-600 rounded-md text-red-600 hover:bg-[rgba(255,0,0,0.2)]"><Trash2 width="18" /></button>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <div class="max-w-sm rounded overflow-hidden shadow-lg">
                            <div class="bg-gray-200 flex justify-center items-center px-14 py-14">
                                <div class="text-center">
                                    <span>No categories to show</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(categs.current_page - 1, categs.last_page)"><ChevronLeft /></button>
                {{ categs.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(categs.current_page + 1, categs.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </AppLayout>
</template>
