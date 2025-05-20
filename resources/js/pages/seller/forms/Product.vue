<script setup lang="ts">
import SellerSideBar from '@/components/SellerSideBar.vue';
import SellerTopBar from '@/components/SellerTopBar.vue';
import { ref } from 'vue';
import { Head, Link, router as Inertia } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

defineProps<{
    categs : Array<{
        id : number,
        name : string,
        type : string,
        image : string
    }>
}>();

const name = ref('');
const short_description = ref('');
const category_id = ref('');
const price = ref('');
const available_quantity = ref('');
const description = ref('');
const images = ref<string[]>([]);

function handleFiles(event: Event) {
    const files = (event.target as HTMLInputElement).files;
    if (!files) return;

    Array.from(files).forEach((file) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            if (typeof e.target?.result === 'string') {
                images.value.push(e.target.result);
            }
        };
        reader.readAsDataURL(file);
    });
}

function removeImage(index: number) {
    images.value.splice(index, 1);
}

function submitForm() {
    const payload = {
        name: name.value,
        sub_name : short_description.value,
        description : description.value,
        price: price.value,
        available_qty : available_quantity.value,
        images: images.value,
        categ_id : category_id.value,
    };
    Inertia.post(route('seller.products.store'), payload, {
        onSuccess: () => {
            showSuccessMessage("Successfully Created", "Product succesfully created.");
            name.value = '';
            short_description.value = '';
            price.value = '';
            available_quantity.value = '';
            description.value = '';
            images.value = [];
        },
        onError: (errors) => {
            console.error(errors);
        },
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
    <Head title="Add product" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <!-- Fixed Sidebar -->
        <SellerSideBar class="hidden md:fixed md:inset-y-0 md:left-0 md:block md:w-64 md:h-screen" />
        <!-- Main Content -->
        <div class="flex-1 p-4 md:p-8 md:ml-64 overflow-y-auto h-screen">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <h1 class="text-2xl font-semibold text-gray-600 tracking-wide">
                    <Link :href="route('seller.products')">My Products</Link> /
                    <span class="text-lg">Add product</span>
                </h1>
            </div>
            <div class="max-w-xl rounded bg-white p-6">
                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="mb-1 block text-gray-600">Product name</label>
                        <input v-model="name" type="text" class="w-full rounded border px-3 py-2" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-gray-600">Product category</label>
                        <select v-model="category_id" class="w-full rounded border px-3 py-2" required >
                            <option value="" disabled>Select a category</option>
                            <option v-for="categ in categs" :key="categ.id" :value="categ.id">
                                {{ categ.name }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-gray-600">Short description</label>
                        <input v-model="short_description" type="text" class="w-full rounded border px-3 py-2" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-gray-600">Price</label>
                        <input v-model="price" type="number" min="0" class="w-full rounded border px-3 py-2" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-gray-600">Available quantity</label>
                        <input v-model="available_quantity" type="number" min="0" class="w-full rounded border px-3 py-2" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-gray-600">Description</label>
                        <textarea v-model="description" rows="6" class="w-full rounded border px-3 py-2" required ></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-gray-600">Product images</label>
                        <input type="file" multiple accept="image/*" @change="handleFiles" class="block" />
                        <div class="mt-3 flex flex-wrap gap-4">
                            <div v-for="(img, idx) in images" :key="idx" class="relative">
                                <img :src="img" class="h-24 w-24 rounded border object-cover" />
                                <button
                                    type="button"
                                    @click="removeImage(idx)"
                                    class="absolute right-0 top-0 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-xs text-white"
                                >
                                    x
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                        Add Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
