<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { defineProps } from 'vue';
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Trash2, CheckCheck } from 'lucide-vue-next';
import Swal from 'sweetalert2';

defineProps<{
    messages: {
        total: number;
        per_page: number;
        current_page: number;
        last_page: number;
        data: Array<{
            id: number;
            name: string;
            email: string;
            subject: string;
            message: string;
            is_read: boolean;
            is_replied: boolean;
        }>;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Contact Messages',
        href: 'admin/contacts',
    },
];

const goToPage = (page: number, max_pages: number) => {
    if (page > 0 && page <= max_pages){
        router.get(`/admin/contacts?page=${page}`);
    }
};

const removeMessage = (id: number) => {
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
            router.delete(`/admin/contacts/${id}`, {
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Deleted!",
                        text: "Contact message has been deleted.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

const markAsRead = (id: number)=>{
    router.put(`/admin/contacts/${id}`, {}, {
        onSuccess : ()=>{
            Swal.fire({
                title: "Success!",
                text: "Contact has been marked as readed.",
                icon: "success"
            });
        }
    });

}
</script>
<template>
    <Head title="Contact messages" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-2">
            <div class="flex justify-between">
                <div></div>
                <div><span class="font-semibold text-lg">{{ messages.current_page }}</span><span class="text-xl"> / </span><span class="font-semibold text-lg">{{ messages.last_page }}</span></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400">
                        <th class="text-center py-2">#</th>
                        <th class="text-center py-2">Name</th>
                        <th class="py-2">Email address</th>
                        <th class="py-2">Subject</th>
                        <th class="text-center py-2">Is read</th>
                        <th class="text-center py-2">Is replied</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="messages.data.length > 0" v-for="(message, index) in messages.data" :key="message.id" class="bg-gray-100 hover:bg-gray-200">
                        <td class="text-center py-2 cursor-pointer">{{ index + 1 }}</td>
                        <td class="text-center py-2 cursor-pointer">{{ message.name }}</td>
                        <td class="py-2 cursor-pointer">{{ message.email }}</td>
                        <td class="py-2 cursor-pointer">{{ message.subject }}</td>
                        <td class="text-center py-2 cursor-pointer"><p class="bg-green-500 inline-block px-1 rounded-md" v-if="message.is_read">Readed</p><p class="bg-orange-500 inline-block px-1 rounded-md" v-else>Unreaded</p></td>
                        <td class="text-center py-2 cursor-pointer"><p class="bg-green-500 inline-block px-1 rounded-md" v-if="message.is_replied">Replied</p><p class="bg-orange-500 inline-block px-1 rounded-md" v-else>Not replied</p></td>
                        <td class="text-center py-2">
                            <button v-if="message.is_read == false" @click="markAsRead(message.id)" class="border border-blue-600 px-[2px] py-[2px] rounded-md mr-3 text-blue-600 hover:bg-[rgba(0,0,255,0.2)]"><CheckCheck /></button>
                            <button @click="removeMessage(message.id)" class="border border-red-600 px-[2px] py-[2px] rounded-md text-red-600 hover:bg-[rgba(255,0,0,0.2)]"><Trash2 /></button>
                        </td>
                    </tr>
                    <tr v-else class="bg-gray-100">
                        <td colspan="6" class="text-center py-2">No messages to show</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(messages.current_page - 1, messages.last_page)"><ChevronLeft /></button>
                {{ messages.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(messages.current_page + 1, messages.last_page)"><ChevronRight /></button>
            </div>
        </div>

    </AppLayout>
</template>
