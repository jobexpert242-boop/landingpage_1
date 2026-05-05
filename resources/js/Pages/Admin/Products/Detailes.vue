<script setup>
import { useForm } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import { ref, computed } from "vue";

const props = defineProps({
    order: Object,
});

const form = useForm({
    quantity: props.order.quantity,
});

const price = computed(() => props.order.product?.discount_price || 0);

const deliveryType = ref("inside");

const deliveryCharge = computed(() => {
    return deliveryType.value === "inside" ? 50 : 100;
});

const total = computed(() => {
    return form.quantity * price.value + deliveryCharge.value;
});

const updateQuantity = () => {
    form.put(`/admin/order/${props.order.id}/quantity`);
};

const showPrint = ref(false);

const printPage = () => {
    showPrint.value = true;

    setTimeout(() => {
        window.print();
        showPrint.value = false;
    }, 300);
};
</script>

<template>
    <Layout>
        <FlashMessage
            v-if="$page.props.flash?.status"
            :message="$page.props.flash.status"
            type="success"
        />

        <button
            @click="printPage"
            class="bg-indigo-600 text-white px-4 py-2 rounded ml-5"
        >
            Print
        </button>

        <div class="grid grid-cols-3 gap-6 p-5">
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-bold text-2xl mb-3">Customer Info</h2>

                <p class="mb-2"><strong>Name:</strong> {{ order.name }}</p>
                <p class="mb-2"><strong>Phone:</strong> {{ order.phone }}</p>
                <p class="mb-2">
                    <strong>Address:</strong> {{ order.address }}
                </p>
                <p class="mb-2">
                    <strong>Country:</strong> {{ order.country }}
                </p>
            </div>

            <!-- PRODUCT -->
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-bold text-2xl mb-3">Product Info</h2>

                <img
                    v-if="order.product?.image"
                    :src="`/storage/${order.product.image}`"
                    class="w-32 mb-3"
                />

                <p class="mb-2">
                    <strong>Name:</strong> {{ order.product?.name }}
                </p>
                <p class="mb-2"><strong>Price:</strong> ৳ {{ price }}</p>
            </div>

            <!-- ORDER -->
            <div class="bg-white p-4 rounded shadow">
                <h2 class="font-bold text-2xl mb-3">Order Info</h2>

                <p class="mb-2">
                    <strong>Order ID:</strong> {{ order.order_id }}
                </p>
                <p class="mb-2"><strong>Status:</strong> {{ order.status }}</p>
                <p class="mb-2">
                    <strong>Payment:</strong> {{ order.payment_method }}
                </p>

                <!-- quantity -->
                <div class="mt-4">
                    <label class="block mb-3">Quantity</label>

                    <div class="flex">
                        <button
                            @click="form.quantity--"
                            :disabled="form.quantity <= 1"
                            class="bg-gray-300 px-3"
                        >
                            -
                        </button>

                        <input
                            v-model="form.quantity"
                            class="border w-16 text-center"
                        />

                        <button
                            @click="form.quantity++"
                            class="bg-gray-300 px-3"
                        >
                            +
                        </button>
                    </div>
                </div>

                <!-- DELIVERY SELECT -->
                <div class="mt-4">
                    <label class="block mb-3">Delivery Area</label>

                    <select
                        v-model="deliveryType"
                        class="border p-2 rounded w-full"
                    >
                        <option value="inside">Inside Dhaka (৳ 50)</option>
                        <option value="outside">Outside Dhaka (৳ 100)</option>
                    </select>
                </div>

                <!-- delivery -->
                <p class="mt-3">
                    <strong>Delivery:</strong> ৳ {{ deliveryCharge }}
                </p>

                <!-- total -->
                <p class="mt-2 text-lg font-bold">Total: ৳ {{ total }}</p>

                <!-- buttons -->
                <div class="flex gap-2 mt-4">
                    <button
                        @click="updateQuantity"
                        class="bg-blue-500 text-white px-4 py-2 rounded"
                    >
                        Update
                    </button>
                </div>
            </div>
        </div>

        <div
            v-if="showPrint"
            id="printArea"
            class="bg-white p-6 m-5 rounded shadow w-full h-full"
        >
            <!-- HEADER -->
            <div class="flex justify-between border-b pb-3 mb-3">
                <h1 class="text-2xl font-bold">🧾 Invoice</h1>
                <span>#{{ order.order_id }}</span>
            </div>

           <div class="flex justify-between">
            <!-- CUSTOMER -->
            <div class="mb-3">
                <h3 class="font-bold mb-2 text-xl">Customer Detailes</h3>
                <p class="mb-2"><strong>Name : </strong>{{ order.name }}</p>
                <p class="mb-2"><strong>Phone : </strong>{{ order.phone }}</p>
                <p class="mb-2"><strong>Address : </strong>{{ order.address }}</p>
            </div>

            <!-- PRODUCT -->
            <div class="mb-4">
                <h2 class="font-bold mb-2 text-xl">Product Details</h2>

                <div class="flex gap-3 items-center">
                    <img
                        v-if="order.product?.image"
                        :src="`/storage/${order.product.image}`"
                        class="w-20 border"
                    />

                    <div>
                        <p class="mb-2">{{ order.product?.name }}</p>
                        <p class="mb-2">Price: ৳ {{ order.product?.discount_price }}</p>
                    </div>
                </div>
            </div>
           </div>

            <!-- TABLE -->
            <table class="w-full border mt-4">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">Item</th>
                        <th class="border p-2">Qty</th>
                        <th class="border p-2">Price</th>
                        <th class="border p-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border p-2">{{ order.product?.name }}</td>
                        <td class="border p-2 text-center">
                            {{ form.quantity }}
                        </td>
                        <td class="border p-2 text-center">৳ {{ price }}</td>
                        <td class="border p-2 text-center">
                            ৳ {{ form.quantity * price }}
                        </td>
                    </tr>

                    <tr>
                        <td colspan="3" class="border p-2 text-right">
                            Delivery
                        </td>
                        <td class="border p-2 text-center">
                            ৳ {{ deliveryCharge }}
                        </td>
                    </tr>

                    <tr>
                        <td colspan="3" class="border p-2 text-right font-bold">
                            Total
                        </td>
                        <td class="border p-2 text-center font-bold">
                            ৳ {{ total }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- FOOTER -->
            <div class="text-center mt-5 text-sm">Thank you ❤️</div>
        </div>
    </Layout>
</template>

<style scoped>
@media print {
    body * {
        visibility: hidden;
    }

    #printArea,
    #printArea * {
        visibility: visible;
    }

    #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    button {
        display: none !important;
    }
}
</style>
