<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '../components/Navbar.vue';
import Footer from '@/components/Footer.vue';
import Slider from '@/components/Slider.vue';
import ItemsSlider from '@/components/ItemsSlider.vue';
import TestimonialSlider from '@/components/TestimonialSlider.vue';


defineProps<{
    slides : Array<{
        image : string,
        heading : string,
        sub_title : string,
        is_active : boolean
    }>,
    products? : Array<{
        id : number,
        name : string,
        sub_name : string,
        available_qty : number,
        sold_qty : number,
        rating : number,
        price : number,
        images : string[],
    }>
}>();
</script>

<template>
    <Head title="Welcome" />
    <Navbar />
    <Slider :slides="slides" />
    <div class="container mx-auto mb-20 px-3 md:px-0">
        <div class="flex items-center flex-col">
            <h1 class="text-gray-700 text-2xl md:text-3xl font-semibold tracking-wide">Why Shop With Us</h1>
            <div class="w-16 py-[2px] mt-1 bg-green-400"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 mt-8 gap-5">
            <div>
                <img src="/images/shoping.jpg" class="md:rounded-l-md w-full object-cover" alt="shoping">
            </div>
            <div class="flex justify-center flex-col">
                <div class="mt-5 border-l-4 border-green-900">
                    <div class="pl-3">
                        <h1 class="text-xl font-semibold text-gray-600">Premium Quality</h1>
                        <p class="text-sm text-gray-500">We handpick every piece to ensure it meets the highest standards — stylish, durable, and comfortable. Our quality speaks for itself.</p>
                    </div>
                </div>
                <div class="mt-5 border-l-4 border-green-900">
                    <div class="pl-3">
                        <h1 class="text-xl font-semibold text-gray-600">Fast & Reliable Shipping</h1>
                        <p class="text-sm text-gray-500">No more long waits. We process orders quickly and deliver straight to your doorstep with reliable shipping partners.</p>
                    </div>
                </div>
                <div class="mt-5 border-l-4 border-green-900">
                    <div class="pl-3">
                        <h1 class="text-xl font-semibold text-gray-600">Premium Quality</h1>
                        <p class="text-sm text-gray-500">We support multiple payment methods with end-to-end encryption, so you can shop worry-free.</p>
                    </div>
                </div>
                <div class="mt-5 border-l-4 border-green-900">
                    <div class="pl-3">
                        <h1 class="text-xl font-semibold text-gray-600">Hassle-Free Returns</h1>
                        <p class="text-sm text-gray-500">Not the right fit? No problem. Enjoy our simple and easy return policy for a stress-free shopping experience.</p>
                    </div>
                </div>
                <div class="mt-5 border-l-4 border-green-900">
                    <div class="pl-3">
                        <h1 class="text-xl font-semibold text-gray-600">Trendy Collections</h1>
                        <p class="text-sm text-gray-500">From timeless basics to bold new trends — we've got styles for every vibe, every season, and every occasion.</p>
                    </div>
                </div>
                <div class="mt-5 border-l-4 border-green-900">
                    <div class="pl-3">
                        <h1 class="text-xl font-semibold text-gray-600">Customer-First Service</h1>
                        <p class="text-sm text-gray-500">Got a question? Our support team is here for you — fast, friendly, and always ready to help.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 mb-20 w-full">
        <div class="container mx-auto py-10">
            <div class="flex items-center flex-col">
                <h1 class="text-white text-2xl md:text-3xl font-semibold tracking-wide">Top Products</h1>
                <div class="w-16 py-[2px] mt-1 bg-green-400"></div>
                <div class="text-center mt-3">
                    <span class="text-white">Check out our most popular styles — loved by our customers for their comfort, quality, and style. From everyday basics to standout pieces, there's something here for everyone.</span>
                </div>
            </div>
            <ItemsSlider :products="products" />
            <div class="flex justify-center">
                <Link href="/products" class="bg-green-700 text-white px-7 py-1 text-lg rounded-sm hover:bg-green-800">View All</Link>
            </div>
        </div>
    </div>
    <div class="mb-20 w-full overflow-hidden">
        <div class="container mx-auto py-10 overflow-hidden">
            <div class="flex items-center flex-col overflow-hidden">
                <h1 class="text-gray-700 text-2xl md:text-3xl font-semibold tracking-wide">What Our Clients Say</h1>
                <div class="w-16 py-[2px] mt-1 bg-green-400"></div>
                <div class="text-center mt-3">
                    <span class="text-gray-700">We're proud to have a growing community of happy customers. Here's what they're saying about their experience with us — from the quality of our clothing to the ease of shopping and customer service.</span>
                </div>
            </div>
            <TestimonialSlider />
        </div>
    </div>
    <Footer />
</template>


