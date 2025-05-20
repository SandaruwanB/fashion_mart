<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { type SharedData, type User } from '@/types';

const dropdownOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);
const page = usePage<SharedData>();
const user = page.props.auth.user as User;

function toggleDropdown() {
    dropdownOpen.value = !dropdownOpen.value;
}

function closeDropdown() {
    dropdownOpen.value = false;
}

function handleClickOutside(event: MouseEvent) {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target as Node)) {
        closeDropdown();
    }
}

onMounted(() => {
    document.addEventListener('mousedown', handleClickOutside);
});
onBeforeUnmount(() => {
    document.removeEventListener('mousedown', handleClickOutside);
});
</script>

<template>
    <header class="flex w-full items-center justify-between border-b border-gray-200 bg-white px-4 py-3">
        <div class="flex items-center space-x-2">
            <button class="text-gray-600 hover:text-gray-900 focus:outline-none md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span class="text-xl font-bold text-gray-800">Fashion Seller</span>
        </div>
        <div class="relative flex items-center space-x-4">
            <span class="mr-1 hidden md:inline">{{ user.name }}</span>
            <button
                @click="toggleDropdown"
                class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-300 font-semibold text-gray-700 focus:outline-none"
            >
                {{ user.name.slice(0, 1).toUpperCase() }}
            </button>
            <transition name="fade">
                <div
                    v-if="dropdownOpen"
                    ref="dropdownRef"
                    class="absolute right-0 z-50 top-10 w-40 rounded border border-gray-200 bg-white shadow-lg"
                >
                    <Link :href="route('seller.profile')" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</Link>
                    <Link method="post" :href="route('logout')" as="button" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-200">
                                Sign out
                    </Link>
                </div>
            </transition>
        </div>
    </header>
</template>

<style scoped>
    .fade-enter-active,
    .fade-leave-active {
        transition: opacity 0.15s;
    }
    .fade-enter-from,
    .fade-leave-to {
        opacity: 0;
    }
</style>
