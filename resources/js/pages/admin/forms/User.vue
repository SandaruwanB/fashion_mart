<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { LoaderCircle } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import InputError from '@/components/InputError.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: '/users',
    },
];

const form = useForm({
    name : '',
    email : '',
    password : '',
    role : ''
});

defineProps<{
    roles : { id: number; name: string }[];
}>();

const submit = ()=>{
    form.errors.name = '';
    form.errors.email = '';
    form.errors.password = '';
    form.errors.role = '';
    let error = false;

    if (form.name == ""){
        form.errors.name = "This field is required *";
        error = true;
    }
    if (form.email == ""){
        form.errors.email = "This field is required *";
        error = true;
    }
    if (form.password == ""){
        form.errors.password = "This field is required";
        error = true;
    }

    if (error){
        return;
    }
    form.role = 1;

    form.post(route('storeuser'), {
        onSuccess : ()=>{
            showSuccessMessage();
        }
    });
}

function showSuccessMessage(title:string, message:string){
    Swal.fire({
        titleText : "Success",
        text : "User account created.",
        icon : "success",
        confirmButtonText : "Got it!",
        confirmButtonColor : "#14A34A"
    });
}
</script>

<template>
    <Head title="Users" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-10 w-full mt-8">
            <h1 class="text-lg">Add user</h1>
            <div class="row mt-8">
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input v-model="form.name" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" type="text" placeholder="User name">
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input v-model="form.email" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" type="email" placeholder="Email">
                        <InputError :message="form.errors.email" />
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input v-model="form.password" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" type="password" placeholder="Password">
                        <InputError :message="form.errors.password" />
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <select v-model="form.role" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" placeholder="Role">
                            <option value="">Select role</option>
                        </select>
                        <InputError :message="form.errors.role" />
                    </div>
                    <div class="w-full col-span-3">
                        <button class="bg-green-700 hover:bg-green-900 text-white px-4 py-2 rounded-md" type="submit">
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            Create
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
