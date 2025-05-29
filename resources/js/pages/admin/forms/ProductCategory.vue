<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import InputError from '@/components/InputError.vue';
import { LoaderCircle } from 'lucide-vue-next';
import Swal from 'sweetalert2';
import { computed, onMounted } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Product category',
        href: '/admin/product/category',
    },
];

const form = useForm({
    image : '',
    name : '',
    type : ''
});

const props = defineProps<{
    categ : {
        id : '',
        image : '',
        name : '',
        type : ''
    }
}>();

onMounted(()=>{
    form.name = props.categ?.name || '';
    form.image = props.categ?.image || '';
    form.type = props.categ?.type || '';
});

const handleFileChange = (event:any) => {
    const file = event.target.files[0];

    const reader = new FileReader();
    reader.readAsDataURL(file);

    reader.onload = ()=>{
        form.image = reader.result as string
    }
};

const isEdit = computed(()=>!!props.categ.id);

const submit = ()=>{
    if (isEdit.value){
        update();
    }else{
        create();
    }
}

const update = ()=>{
    form.put(route('categ.update', {id : props.categ.id}), {
        onSuccess : ()=>{
            showSuccessMessage("Successfully Updated", "Product category succesfully update.")
        }
    });
}

const create = ()=>{
    form.post(route('categ.store'),{
        onSuccess : ()=>{
            showSuccessMessage("Successfully Created", "Product category succesfully created.");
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
                    <span v-if="!categ.name">Add Product Category</span><span v-else>{{ categ.name }}</span>
                </h1>
                <form @submit.prevent="submit" class="space-y-6">
                    <div v-if="form.image" class="flex justify-center mb-4">
                        <img :src="form.image" alt="image" class="rounded-lg shadow-md max-h-56 object-contain border border-gray-200">
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Image</label>
                        <input @change="handleFileChange" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition" accept="image/*" type="file" placeholder="Image">
                        <InputError :message="form.errors.image" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Category name</label>
                        <input v-model="form.name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition" type="text" placeholder="Category name">
                        <InputError :message="form.errors.name" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Category type</label>
                        <input v-model="form.type" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition" type="text" placeholder="Category type">
                        <InputError :message="form.errors.type" />
                    </div>
                    <div>
                        <button v-if="!props.categ.name" class="bg-green-700 hover:bg-green-900 text-white px-4 py-2 rounded-md" type="submit">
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
