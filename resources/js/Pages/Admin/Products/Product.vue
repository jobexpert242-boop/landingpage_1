<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import FileInput from "@/Shared/FileInput.vue";
import RichTextEditor from "@/Shared/RichTextEditor.vue";

const props = defineProps({
    product: Object,
});

const form = useForm({
    name: props.product?.name || "",
    heading1: props.product?.heading1 || "",
    heading2: props.product?.heading2 || "",
    video: props.product?.video || "",
    regular_price: props.product?.regular_price || "",
    discount_price: props.product?.discount_price || "",
    return_day: props.product?.return_day || "",
    facility: props.product?.facility || "",
    why_us_product: props.product?.why_us_product || "",
    phone: props.product?.phone || "",
    image: null,
});

const submit = () => {
    if (props.product) {
        form.post(`/admin/product/${props.product.id}`, {
            forceFormData: true,
            data: {
                _method: "put",
            },
        });
    } else {
        form.post("/admin/product", {
            forceFormData: true,
        });
    }
};
</script>

<template>
    <Layout>
    <Head title="Add Product Page" />
        <FlashMessage
            v-if="$page.props.flash?.status"
            :message="$page.props.flash.status"
            type="success"
        />

        <div class="grid grid-cols-2 gap-6">
            <!-- LEFT SIDE (Product View) -->
            <div class="bg-white p-4 border border-slate-300 rounded shadow">
                <h2 class="text-xl font-bold mb-2">Product Preview</h2>

                <div v-if="product">
                    <h3 class="text-4xl pb-2">{{ product.name }}</h3>
                    <h3 class="text-3xl pb-2">{{ product.heading1 }}</h3>
                    <p class="text-2xl pb-2">{{ product.heading2 }}</p>
                    <p class="pb-2 text-xl">
                        Price: {{ product.regular_price }}
                    </p>
                    <p class="pb-2 text-xl">
                        Discount: {{ product.discount_price }}
                    </p>
                    <p class="pb-2 text-xl">
                        Return Days: {{ product.return_day }}
                    </p>
                    <p class="pb-2 text-xl">Phone: {{ product.phone }}</p>
                </div>

                <div v-else>
                    <p>No product available</p>
                </div>
            </div>

            <!-- RIGHT SIDE (Form) -->
            <div class="bg-white p-4 border border-slate-300 rounded shadow">
                <h2 class="text-xl font-bold mb-2">
                    {{ product ? "Update Product" : "Create Product" }}
                </h2>

                <form @submit.prevent="submit" class="space-y-3">
                    <div>
                        <label for="" class="form-label">Product Name</label>
                        <input
                            v-model="form.name"
                            placeholder="Product Name"
                            class="input"
                        />
                        <div
                            v-if="form.errors.name"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.name }}
                        </div>
                    </div>
                    <div>
                        <label for="" class="form-label">Heading 1</label>
                        <input
                            v-model="form.heading1"
                            placeholder="Heading 1"
                            class="input"
                        />
                        <div
                            v-if="form.errors.heading1"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.heading1 }}
                        </div>
                    </div>

                    <div>
                        <label for="" class="form-label">Heading 2</label>
                        <input
                            v-model="form.heading2"
                            placeholder="Heading 2"
                            class="input"
                        />
                        <div
                            v-if="form.errors.heading2"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.heading2 }}
                        </div>
                    </div>

                    <div>
                        <label for="" class="form-label">Youtube Video</label>
                        <input
                            v-model="form.video"
                            placeholder="Video"
                            class="input"
                        />
                        <div
                            v-if="form.errors.video"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.video }}
                        </div>
                    </div>

                    <div>
                        <label for="" class="form-label">Regular Price</label>
                        <input
                            v-model="form.regular_price"
                            placeholder="Regular Price"
                            class="input"
                        />
                        <div
                            v-if="form.errors.regular_price"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.regular_price }}
                        </div>
                    </div>

                    <div>
                        <label for="" class="form-label">Discount Price</label>
                        <input
                            v-model="form.discount_price"
                            placeholder="Discount Price"
                            class="input"
                        />
                        <div
                            v-if="form.errors.discount_price"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.discount_price }}
                        </div>
                    </div>

                    <div>
                        <label for="" class="form-label">Return Day</label>
                        <input
                            v-model="form.return_day"
                            placeholder="Return Day"
                            class="input"
                        />
                        <div
                            v-if="form.errors.return_day"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.return_day }}
                        </div>
                    </div>

                    <RichTextEditor
                        v-model="form.facility"
                        label="Facility"
                        placeholder="Write your facility..."
                        :error="form.errors.facility"
                    />

                    <RichTextEditor
                        v-model="form.why_us_product"
                        label="Why Us Our Product"
                        placeholder="Write your Why Us Our Product..."
                        :error="form.errors.why_us_product"
                    />

                    <div>
                        <label for="" class="form-label">Phone</label>
                        <input
                            v-model="form.phone"
                            placeholder="Phone"
                            class="input"
                        />
                        <div
                            v-if="form.errors.phone"
                            class="text-red-500 text-sm"
                        >
                            {{ form.errors.phone }}
                        </div>
                    </div>

                    <div>
                        <label for="" class="form-label">Image</label>
                        <FileInput
                            v-model="form.image"
                            label="Site Image"
                            accept="image/*"
                            :multiple="false"
                            :error="form.errors.image"
                        />
                        <img
                            v-if="product?.image"
                            :src="`/storage/${product.image}`"
                            class="w-20 h-20 mt-2 border"
                        />
                    </div>

                    <button
                        type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded"
                    >
                        {{ product ? "Update" : "Create" }}
                    </button>
                </form>
            </div>
        </div>
    </Layout>
</template>

<style scoped>
.input {
    width: 100%;
    border: 1px solid #ccc;
    padding: 8px;
    border-radius: 6px;
}
</style>
