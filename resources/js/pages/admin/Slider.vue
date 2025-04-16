<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Trash2, ChevronLeft, ChevronRight, Pencil, ShieldCheck, ShieldMinus } from 'lucide-vue-next';

defineProps<{
    slides : Array<{
        image : string,
        heading : string,
        sub_title : string,
        is_active : boolean
    }>
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Home Slider',
        href: 'admin/slider',
    },
];
</script>
<template>
    <Head title="Home Slider" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-10">
            <div class="flex justify-between">
                <div><Link href="/admin/slider/add" class="bg-green-700 text-white px-3 py-2 rounded-md hover:bg-green-800">Create</Link></div>
                <div></div>
            </div>
            <table class="table-auto w-full mt-3">
                <thead>
                    <tr class="bg-gray-400">
                        <th class="text-center py-2">#</th>
                        <th class="text-center py-2">Image</th>
                        <th class="text-start py-2">Heading</th>
                        <th class="py-2 text-start">Sub heading</th>
                        <th class="text-center py-2">Is active</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="slides.length > 0" v-for="(slide, index) in slides" :key="index">
                        <td class="text-center py-2">{{ index + 1 }}</td>
                        <td class="flex justify-center items-center"><img :src="slide.image" width="50" alt="img"></td>
                        <td class="py-2">{{ slide.heading.split(" ").slice(0, 6).join(" ") + "..." }}</td>
                        <td class="py-2">{{ slide.sub_title.split(" ").slice(0, 10).join(" ") + "..." }}</td>
                        <td class="py-2 text-center">
                            <span class="px-2 py-[1px] bg-green-400 rounded-lg" v-if="slide.is_active">Active</span>
                            <span class="px-2 py[1px] bg-red-400 rounded-lg" v-else>Deactive</span>
                        </td>
                        <td>
                            <button v-if="slide.is_active" class="border border-yellow-600 px-[2px] py-[2px] rounded-md mr-3 text-yellow-600 hover:bg-[rgba(201,212,53,0.47)]"><ShieldCheck /></button>
                            <button v-else class="border border-gray-600 px-[2px] py-[2px] rounded-md mr-3 text-gray-600 hover:bg-[rgba(51,51,51,0.2)]"><ShieldMinus /></button>
                            <button class="border border-blue-600 px-[2px] py-[2px] rounded-md mr-3 text-blue-600 hover:bg-[rgba(0,0,255,0.2)]"><Pencil /></button>
                            <button class="px-[2px] py-[2px] border border-red-600 rounded-md text-red-600 hover:bg-[rgba(255,0,0,0.2)]"><Trash2 /></button>
                        </td>
                    </tr>
                    <tr v-else>
                        <td class="text-center py-2" colspan="6">No Slides to Show</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
