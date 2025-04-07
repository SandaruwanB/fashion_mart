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
        <div class="px-10 w-full mt-8">
            <h1 class="text-lg"><span v-if="!props.user">Add user</span><span v-else>{{ props.user.name }}</span></h1>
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
                        <select v-model="form.role" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md">
                            <option value="">Select role</option>
                            <option v-for="role in roles" :key="role.id" :value="role.id">
                                {{ role.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.role" />
                    </div>
                    <div class="w-full col-span-3">
                        <button v-if="!props.user" class="bg-green-700 hover:bg-green-900 text-white px-4 py-2 rounded-md" type="submit">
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
