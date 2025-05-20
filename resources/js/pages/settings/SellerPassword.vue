<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import SellerSideBar from '@/components/SellerSideBar.vue';
    import SellerTopBar from '@/components/SellerTopBar.vue';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import InputError from '@/components/InputError.vue';
    import SettingsLayout from '@/layouts/settings/SellerLayout.vue';

    const passwordInput = ref<HTMLInputElement | null>(null);
    const currentPasswordInput = ref<HTMLInputElement | null>(null);

    const form = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const updatePassword = () => {
        form.put(route('seller.password.update'), {
            preserveScroll: true,
            onSuccess: () => form.reset(),
            onError: (errors: any) => {
                if (errors.password) {
                    form.reset('password', 'password_confirmation');
                    if (passwordInput.value instanceof HTMLInputElement) {
                        passwordInput.value.focus();
                    }
                }

                if (errors.current_password) {
                    form.reset('current_password');
                    if (currentPasswordInput.value instanceof HTMLInputElement) {
                        currentPasswordInput.value.focus();
                    }
                }
            },
        });
    };
</script>

<template>
    <Head title="Password settings" />
    <div class="flex h-screen flex-col overflow-hidden">
        <SellerTopBar />
        <SellerSideBar class="hidden md:fixed md:inset-y-0 md:left-0 md:block md:w-64 md:h-screen" />
        <div class="flex-1 p-4 md:p-8 md:ml-64 overflow-y-auto h-screen">
            <div class="container mx-auto mt-20 min-h-[70vh]">
                <SettingsLayout>
                    <div class="space-y-6">
                        <HeadingSmall title="Update password" description="Ensure your account is using a long, random password to stay secure" />

                        <form @submit.prevent="updatePassword" class="space-y-6">
                            <div class="grid gap-2">
                                <Label for="current_password">Current password</Label>
                                <Input
                                    id="current_password"
                                    ref="currentPasswordInput"
                                    v-model="form.current_password"
                                    type="password"
                                    class="mt-1 block w-full"
                                    autocomplete="current-password"
                                    placeholder="Current password"
                                />
                                <InputError :message="form.errors.current_password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password">New password</Label>
                                <Input
                                    id="password"
                                    ref="passwordInput"
                                    v-model="form.password"
                                    type="password"
                                    class="mt-1 block w-full"
                                    autocomplete="new-password"
                                    placeholder="New password"
                                />
                                <InputError :message="form.errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation">Confirm password</Label>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    class="mt-1 block w-full"
                                    autocomplete="new-password"
                                    placeholder="Confirm password"
                                />
                                <InputError :message="form.errors.password_confirmation" />
                            </div>

                            <div class="flex items-center gap-4">
                                <Button :disabled="form.processing">Save password</Button>

                                <TransitionRoot
                                    :show="form.recentlySuccessful"
                                    enter="transition ease-in-out"
                                    enter-from="opacity-0"
                                    leave="transition ease-in-out"
                                    leave-to="opacity-0"
                                >
                                    <p v-if="form.recentlySuccessful" class="text-sm text-neutral-600">Saved</p>
                                </TransitionRoot>
                            </div>
                        </form>
                    </div>
                </SettingsLayout>
            </div>
        </div>
    </div>
</template>
