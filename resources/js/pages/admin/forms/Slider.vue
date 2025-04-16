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
        <div class="px-10 w-full mt-8">
            <h1 class="text-lg"><span v-if="!slide">Add Slider Item</span><span v-else>{{ slide.id }}</span></h1>
            <div class="row mt-8">
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div v-if="form.image" class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <img :src="form.image" alt="image">
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input @change="handleFileChange" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" type="file" placeholder="Image">
                        <InputError :message="form.errors.image" />
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input v-model="form.heading" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Heading">
                        <InputError :message="form.errors.heading" />
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <textarea rows="5" v-model="form.sub_title" class="w-full px-4 py-2 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Sub heading">
                        </textarea>
                        <InputError :message="form.errors.sub_title" />
                    </div>
                    <div class="w-full col-span-3">
                        <button v-if="!slide" class="bg-green-700 hover:bg-green-900 text-white px-4 py-2 rounded-md" type="submit">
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
