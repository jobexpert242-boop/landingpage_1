<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import FileInput from "@/Shared/FileInput.vue";

const props = defineProps({
    sliders: Array,
});

const form = useForm({
    images: [],
});

const submit = () => {
    form.post("/admin/slider", {
        forceFormData: true,
    });
};

const handleFileChange = (e) => {
    form.images = Array.from(e.target.files);
};
</script>

<template>
    <Layout>
    <Head title="Add Slider Image" />
        <FlashMessage
            v-if="$page.props.flash?.status"
            :message="$page.props.flash.status"
            type="success"
        />

        <div class="grid grid-cols-2 gap-6">
            <!-- LEFT SIDE (All Images) -->
            <div class="bg-white p-4 border border-slate-300 rounded shadow">
                <h2 class="text-xl font-bold mb-3">All Slider Images</h2>

                <div class="grid grid-cols-3 gap-3">
                    <div
                        v-for="slider in sliders"
                        :key="slider.id"
                        class="relative"
                    >
                        <img
                            :src="`/storage/${slider.image}`"
                            class="w-full h-24 object-cover rounded"
                        />

                        <button
                            @click="
                                $inertia.delete(`/admin/slider/${slider.id}`)
                            "
                            class="absolute top-1 right-1 bg-red-500 text-white text-xs px-2 py-1 rounded"
                        >
                            X
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE (Upload Form) -->
            <div class="bg-white p-4 border border-slate-300 rounded shadow">
                <h2 class="text-xl font-bold mb-3">Upload Images</h2>

                <form @submit.prevent="submit" class="space-y-3">
                    <FileInput
                        v-model="form.images"
                        label="Image"
                        accept="image/*"
                        :multiple="true"
                        :error="form.errors.images"
                    />

                    <button class="bg-blue-500 text-white px-4 py-2 rounded">
                        Upload
                    </button>
                </form>
            </div>
        </div>
    </Layout>
</template>
