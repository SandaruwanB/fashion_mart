<script setup lang="ts">
import { onMounted, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { LoaderCircle } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { type BreadcrumbItem } from '@/types';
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

const props = defineProps<{
    roles : { id: number; name: string }[];
    user : {
        id : number,
        name : string,
        email : string,
        role_id : string
    }
}>();

onMounted(()=>{
    form.name = props.user?.name || '';
    form.email = props.user?.email || '';
    form.role = props.user?.role_id || '';
});

const isEdit = computed(()=>!!props.user);

const submit = ()=>{
    if (isEdit.value){
        update();
    } else {
        create();
    }
}

const create = ()=>{
    form.post(route('users.store'), {
        onSuccess : ()=>{
            showSuccessMessage("Success", "User account created.");
        }
    });
}
const update = ()=>{
    form.put(route('users.update',{id : props.user.id}), {
        onSuccess : ()=>{
            showSuccessMessage("Updated", "User account successfully updated.");
        }
    });
}

function showSuccessMessage(title:string, message:string){
    Swal.fire({
        titleText : title,
        text : message,
        icon : "success",
        confirmButtonText : "Ok",
        confirmButtonColor : "#14A34A"
    });
}
</script>

<template>
    <Head title="Users" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="max-w-3xl">
            <div class="bg-white rounded-xl p-8">
                <h1 class="text-2xl font-bold mb-8 text-gray-700 flex items-center gap-2">
                    <span v-if="!props.user.id">Add user</span><span v-else>{{ props.user.name }}</span>
                </h1>
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">User name</label>
                        <input v-model="form.name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition" type="text" placeholder="User name">
                        <InputError :message="form.errors.name" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Email</label>
                        <input v-model="form.email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition" type="email" placeholder="Email">
                        <InputError :message="form.errors.email" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Password</label>
                        <input v-model="form.password" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition" type="password" placeholder="Password">
                        <InputError :message="form.errors.password" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">User role</label>
                        <select v-model="form.role" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition">
                            <option value="">Select role</option>
                            <option v-for="role in roles" :key="role.id" :value="role.id">
                                {{ role.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.role" />
                    </div>
                    <div class="w-full col-span-3">
                        <button v-if="!props.user.id" class="bg-green-700 hover:bg-green-900 text-white px-4 py-2 rounded-md" type="submit">
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            Create
                        </button>
                        <button v-else class="bg-green-700 hover:bg-green-900 text-white px-4 py-2 rounded-md" type="submit">
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
