<script setup lang="ts">
import { TransitionRoot } from '@headlessui/vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

import DeleteUser from '@/components/DeleteUser.vue';
import Footer from '@/components/Footer.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import Navbar from '@/components/Navbar.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import SettingsLayout from '@/layouts/settings/UserLayout.vue';
import { type SharedData, type User } from '@/types';
import { ref } from 'vue';
import Swal from 'sweetalert2';

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
    isRequested?: boolean;
}

defineProps<Props>();
const page = usePage<SharedData>();
const user = page.props.auth.user as User;
const showModal = ref(false);

function openModal() {
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
}

const form = useForm({
    name: user.name,
    email: user.email,
});

const sellerForm = useForm({
    nic : '',
    contact : '',
    address : '',
});

const submit = () => {
    form.patch(route('user.profile.update'), {
        preserveScroll: true,
    });
};

const submitSellerRequest = () => {
    sellerForm.post(route('seller.request.store'), {
        onSuccess : ()=>{
            closeModal();
            Swal.fire({
                titleText : "Requested",
                text :  "Thaks for the submitting.Please wait for the response.",
                icon : "success",
                confirmButtonText : "Ok",
                confirmButtonColor : "#14A34A"
            });
        }
    });
}
</script>

<template>
    <Head title="Profile settings" />
    <Navbar />
    <div class="container mx-auto mt-20 min-h-[70vh]">
        <SettingsLayout>
            <div class="flex flex-col space-y-6">
                <HeadingSmall title="Profile information" description="Update your name and email address" />

                <form @submit.prevent="submit" class="space-y-6">
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input id="name" class="mt-1 block w-full" v-model="form.name" required autocomplete="name" placeholder="Full name" />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input
                            id="email"
                            type="email"
                            class="mt-1 block w-full"
                            v-model="form.email"
                            required
                            autocomplete="username"
                            placeholder="Email address"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div v-if="mustVerifyEmail && !user.email_verified_at">
                        <p class="-mt-4 text-sm text-muted-foreground">
                            Your email address is unverified.
                            <Link
                                :href="route('verification.send')"
                                method="post"
                                as="button"
                                class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:!decoration-current dark:decoration-neutral-500"
                            >
                                Click here to resend the verification email.
                            </Link>
                        </p>

                        <div v-if="status === 'verification-link-sent'" class="mt-2 text-sm font-medium text-green-600">
                            A new verification link has been sent to your email address.
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <Button :disabled="form.processing">Save</Button>

                        <TransitionRoot
                            :show="form.recentlySuccessful"
                            enter="transition ease-in-out"
                            enter-from="opacity-0"
                            leave="transition ease-in-out"
                            leave-to="opacity-0"
                        >
                            <p class="text-sm text-neutral-600">Saved.</p>
                        </TransitionRoot>
                    </div>
                </form>
                <div>
                    <button v-if="isRequested == false" @click="openModal" class="rounded-md bg-green-700 px-2 py-1 text-white hover:bg-green-600">Become a seller</button>
                    <button v-else class="rounded-md bg-gray-700 px-2 py-1 text-white" disabled>Requested to Become a seller</button>
                </div>
            </div>
            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                <div class="relative w-full max-w-md rounded-lg bg-white p-6">
                    <h2 class="mb-4 text-xl font-semibold">Become a Seller</h2>
                    <p class="mt-4 mb-4 text-red-500"><span class="font-bold">Note</span> : This will restrict your purchasing option after became a seller.</p>
                    <form @submit.prevent="submitSellerRequest">
                        <div class="mb-4">
                            <label class="mb-1 block">NIC number</label>
                            <input v-model="sellerForm.nic" type="text" class="w-full rounded-md border px-3 py-2" />
                            <InputError class="mt-1" :message="sellerForm.errors.nic" />
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block">Contact number</label>
                            <input v-model="sellerForm.contact" type="text" class="w-full rounded-md border px-3 py-2" />
                            <InputError class="mt-1" :message="sellerForm.errors.contact" />
                        </div>
                        <div class="mb-4">
                            <label class="mb-1 block">Permanant address</label>
                            <input v-model="sellerForm.address" type="text" class="w-full rounded-md border px-3 py-2" />
                            <InputError class="mt-1" :message="sellerForm.errors.address" />
                        </div>
                        <div class="mt-4 flex justify-end gap-2">
                            <button type="button" @click="closeModal" class="rounded-md bg-gray-300 px-3 py-1 hover:bg-gray-400">Cancel</button>
                            <button type="submit" class="rounded-md bg-green-600 px-3 py-1 text-white hover:bg-green-700">Request</button>
                        </div>
                    </form>
                </div>
            </div>
            <DeleteUser />
        </SettingsLayout>
    </div>
    <Footer />
</template>
