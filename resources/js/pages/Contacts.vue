<script setup lang="ts">
    import { Head, useForm } from '@inertiajs/vue3';
    import Navbar from '@/components/Navbar.vue';
    import Footer from '@/components/Footer.vue';
    import InputError from '@/components/InputError.vue';
    import MapTracker from '@/components/MapTracker.vue';
    import Swal from 'sweetalert2';
    import { LoaderCircle } from 'lucide-vue-next';

    const form = useForm({
        name : '',
        email : '',
        subject : '',
        message : ''
    });

    const submit = ()=>{
        form.errors.name = "";
        form.errors.email = "";
        form.errors.subject = "";
        form.errors.message = "";
        let error = false;

        const messages = [
            "Hooray! Your message has been sent successfully! We'll get back to you soon.",
            "Boom! Your message is on its way. We'll reach out to you shortly!",
            "Success! Your message was delivered. Sit back and relax while we review it.",
            "Whoo-hoo! Thanks for reaching out! We'll be in touch soon.",
            "Your message just took off! Expect a response shortly.",
        ];

        if (form.name == ""){
            form.errors.name = "This field is required. *";
            error = true;
        }
        if (form.email == "" || !/\S+@\S+\.\S+/.test(form.email)){
            form.errors.email = "Invalid email address. *";
            error = true;
        }
        if (form.subject == ""){
            form.errors.subject = "This field is required. *";
            error = true;
        }
        if (form.message == ""){
            form.errors.message = "This field is required. *";
            error = true;
        }

        if (error){
            return;
        }

        const randomMessage = messages[Math.floor(Math.random() * messages.length)];
        form.post(route('storecontact'), {
            onFinish : ()=>{
                form.reset("name","email","subject","message");
                showSuccessMessage("Hooray!", randomMessage);
            }
        });

    }

    function showSuccessMessage(title:string, message:string){
        Swal.fire({
            titleText : title,
            text : message,
            icon : "success",
            confirmButtonText : "Got it!",
            confirmButtonColor : "#14A34A"
        });
    }


</script>

<template>
    <Head title="Contacts" />
    <Navbar />
    <div class="w-full text-center mt-40 mb-10 md:mb-40 px-3 md:px-0">
        <div class="container mx-auto">
            <h1 class="text-gray-800 font-bold text-[2rem] mb-2">Contact Us</h1>
            <div class="w-full h-[3px] px-2 bg-green-600"></div>
            <div class="mt-3">
                <p class="text-lg text-gray-500 tracking-wide px-5">
                    Have a question or need help? We're here for you. Whether it's about our products, your order, or anything else — feel free to reach out. We're always happy to assist!
                </p>
            </div>
        </div>
        <div class="container mx-auto mt-20">
            <MapTracker />
        </div>
        <div class="container mx-auto grid grid-cols-1 gap-5 mt-20 md:grid-cols-3 text-start">
            <div>
                <div class="grid grid-cols-5 gap-3">
                    <div class="flex justify-center text-green-700">
                        <v-icon name="ri-map-pin-line" scale="1.8" />
                    </div>
                    <div class="col-span-4">
                        <h2 class="text-2xl text-gray-700 font-medium">Location :</h2>
                        <h6 class="mt-1 text-gray-500">Fashion Mart, Keppitigala Road, Rideegama.</h6>
                    </div>
                </div>
                <div class="grid grid-cols-5 mt-10 gap-3">
                    <div class="flex justify-center text-green-700">
                        <v-icon name="md-email-outlined" scale="1.8" />
                    </div>
                    <div class="col-span-4">
                        <h2 class="text-2xl text-gray-700 font-medium">Email :</h2>
                        <h6 class="mt-1 text-gray-500">fashionmart@gmail.com</h6>
                    </div>
                </div>
                <div class="grid grid-cols-5 mt-10 gap-3">
                    <div class="flex justify-center text-green-700">
                        <v-icon name="md-call-outlined" scale="1.8" />
                    </div>
                    <div class="col-span-4">
                        <h2 class="text-2xl text-gray-700 font-medium">Call :</h2>
                        <h6 class="mt-1 text-gray-500 tracking-wide">+9477 555 4481 / +9470 262 3115</h6>
                    </div>
                </div>
            </div>
            <div class="col-span-2 mt-10 md:mt-0">
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="w-full col-span-2 md:col-auto">
                        <input v-model="form.name" class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Your Name">
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="w-full col-span-2 mt-5 md:mt-0 md:col-auto">
                        <input v-model="form.email" class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Your Email">
                        <InputError :message="form.errors.email" />
                    </div>
                    <div class="col-span-2 mt-5">
                        <input v-model="form.subject" class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" type="text" placeholder="Subject">
                        <InputError :message="form.errors.subject" />
                    </div>
                    <div class="col-span-2 mt-5">
                        <textarea v-model="form.message" class="w-full px-4 py-3 border-[1px] border-gray-400 rounded-md" rows="4" placeholder="Message"></textarea>
                        <InputError :message="form.errors.message" />
                    </div>
                    <div class="col-span-2 flex justify-center mt-3">
                        <button type="submit" class="bg-[#16a34a] text-white px-6 py-2 tracking-wide text-lg rounded-3xl hover:bg-green-700 transition-all delay-75 ease-in-out">
                            <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <Footer />
</template>
