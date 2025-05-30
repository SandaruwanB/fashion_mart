<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { Trash2, ChevronLeft, ChevronRight, ShieldPlus, ShieldMinus } from 'lucide-vue-next';
import Swal from 'sweetalert2';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Testimonials',
        href: 'admin/testimonials',
    },
];

const search = ref('');
const props = defineProps<{
    testimonials : {
        total : number,
        per_page : number,
        current_page : number,
        last_page : number,
        data : Array<{
            id : number,
            user : {
                name : string
            },
            rate : number | string,
            comment : string,
            is_approved : boolean | string,
            updated_at : string
        }>
    }
}>();

watch(search, (newSearch) => {
    router.get(route('admin.testimonials'), { search: newSearch }, {
        preserveState: true,
        replace: true,
    });
});

const goToPage = (page: number, max_pages: number)=>{
    if (page > 0 && page <= max_pages){
        router.get(`/admin/testimonials?page=${page}`);
    }
}

const enable = (id:number)=>{
    router.put(`/admin/testimonials/active/${id}`,{},{
        onSuccess : ()=>{
            Swal.fire({
                title: "Enabled!",
                text: "Testimonial has been enabled.",
                icon: "success"
            });
        }
    });
}

const disable = (id:number)=>{
    router.put(`/admin/testimonials/deactive/${id}`,{},{
        onSuccess : ()=>{
            Swal.fire({
                title: "Disabled!",
                text: "Testimonial has been disabled.",
                icon: "success"
            });
        }
    });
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
            router.delete(`/admin/testimonials/${id}`, {
                onSuccess : ()=>{
                    Swal.fire({
                        title: "Removed!",
                        text: "Testimonial has been deleted.",
                        icon: "success"
                    });
                }
            });
        }
    });
}

</script>
<template>
    <Head title="Testimonials" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-10">
            <div class="flex justify-between">
                <div>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search testimonials..."
                        class="rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                    />
                </div>
                <div></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400 px-2">
                        <th class="text-start py-2">User</th>
                        <th class="text-center py-2">Rate</th>
                        <th class="text-start py-2">Comment</th>
                        <th class="text-center py-2">Date</th>
                        <th class="text-center py-2">Is active</th>
                        <th class="py-2 text-end"></th>
                    </tr>
                </thead>
                <tbody v-if="props.testimonials.data.length > 0">
                    <tr v-for="testimonial in testimonials.data" v-bind:key="testimonial.id" class="bg-gray-100 hover:bg-gray-200">
                        <td class="py-2 text-start">{{ testimonial.user.name }}</td>
                        <td class="py-2 text-center">{{ testimonial.rate }}</td>
                        <td class="py-2 text-start">{{ testimonial.comment }}</td>
                        <td class="py-2 text-center">{{ testimonial.updated_at.split('T')[0] }}</td>
                        <td class="text-center">
                            <span class="bg-green-600 text-white rounded-sm px-1 py-1" v-if="testimonial.is_approved">Active</span>
                            <span class="bg-red-600 text-white rounded-sm px-1 py-1" v-else>Inactive</span>
                        </td>
                        <td>
                            <button v-if="testimonial.is_approved" @click="disable(testimonial.id)" class="ml-[4px] px-[2px] py-[1px] border border-yellow-600 rounded-md text-yellow-600 hover:bg-[rgba(84,88,24,0.2)]"><ShieldMinus width="18" /></button>
                            <button v-else @click="enable(testimonial.id)" class="ml-[4px] px-[2px] py-[1px] border border-green-600 rounded-md text-green-600 hover:bg-[rgba(19,75,22,0.2)]"><ShieldPlus width="18" /></button>
                            <button @click="deleteItem(testimonial.id)" class="ml-[4px] px-[2px] py-[1px] border border-red-600 rounded-md text-red-600 hover:bg-[rgba(255,0,0,0.2)]"><Trash2 width="18" /></button>
                        </td>
                    </tr>
                </tbody>
                <tbody v-else>
                    <tr class="bg-gray-100 hover:bg-gray-200">
                        <td class="py-2 text-center" colspan="6">No testimonials to show</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-10 flex items-center">
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md mr-3 hover:bg-gray-950" @click="goToPage(testimonials.current_page - 1, testimonials.last_page)"><ChevronLeft /></button>
                {{ testimonials.current_page }}
                <button class="bg-gray-800 text-white px-1 py-1 rounded-md ml-3 hover:bg-gray-950" @click="goToPage(testimonials.current_page + 1, testimonials.last_page)"><ChevronRight /></button>
            </div>
        </div>
    </AppLayout>
</template>
