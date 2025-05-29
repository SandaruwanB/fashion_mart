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
        title: 'Slider Item',
        href: '/admin/slider',
    },
];

const form = useForm({
    image : "",
    heading : "",
    sub_title : ""
});

const props = defineProps<{
    slide : {
        id : number,
        image : string,
        heading : string,
        sub_title : string,
        is_active : boolean
    }
}>();

onMounted(()=>{
    form.image = props.slide?.image;
    form.heading = props.slide?.heading;
    form.sub_title = props.slide?.sub_title;
})

const isEdit = computed(()=>!!props.slide);

const submit = ()=>{
    if (isEdit.value){
        update();
    } else {
        store();
    }
}

const store = ()=>{
    form.post(route('slider.store'), {
        onSuccess : ()=>{
            showSuccessMessage("Success", "Slide item created");
        }
    });
}

const update = ()=>{
    form.put(route('slider.update', {id : props.slide.id}), {
        onSuccess : ()=>{
            showSuccessMessage("Updated", "Slide item successfully updated.");
        }
    });
}

const handleFileChange = (event:any) => {
    const file = event.target.files[0];

    const reader = new FileReader();
    reader.readAsDataURL(file);

    reader.onload = ()=>{
        form.image = reader.result as string
    }
};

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
    <Head title="Slider item" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="max-w-3xl">
            <div class="bg-white rounded-xl p-8">
                <h1 class="text-2xl font-bold mb-8 text-gray-700 flex items-center gap-2">
                    <span v-if="!slide">Add Slider Item</span>
                    <span v-else>Edit Slider #{{ slide.id }}</span>
                </h1>
                <form @submit.prevent="submit" class="space-y-6">
                    <div v-if="form.image" class="flex justify-center mb-4">
                        <img :src="form.image" alt="image" class="rounded-lg shadow-md max-h-56 object-contain border border-gray-200" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Image</label>
                        <input
                            @change="handleFileChange"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition"
                            type="file"
                            accept="image/*"
                        >
                        <InputError :message="form.errors.image" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Heading</label>
                        <input
                            v-model="form.heading"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition"
                            type="text"
                            placeholder="Heading"
                        >
                        <InputError :message="form.errors.heading" />
                    </div>
                    <div>
                        <label class="block text-gray-600 font-medium mb-1">Sub Title</label>
                        <textarea
                            rows="4"
                            v-model="form.sub_title"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-400 focus:border-green-400 transition"
                            placeholder="Sub heading"
                        ></textarea>
                        <InputError :message="form.errors.sub_title" />
                    </div>
                    <div class="flex justify-end">
                        <button
                            class="bg-green-600 hover:bg-green-700 transition text-white px-6 py-2 rounded-md font-semibold flex items-center gap-2 shadow"
                            type="submit"
                            :disabled="form.processing"
                        >
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            <span>{{ slide ? 'Update' : 'Create' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
