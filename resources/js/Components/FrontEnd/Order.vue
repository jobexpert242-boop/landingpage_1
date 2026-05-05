<script setup>
import { ref, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import FlashMessage from "@/Shared/FlashMessage.vue";

const props = defineProps({
    product: Object,
});

// loader
const loading = ref(false);

// form
const form = useForm({
    name: "",
    country: "",
    address: "",
    phone: "",
    quantity: 1,
    payment_method: "cod",
    trx_number: "",
    trx_id: "",
    product_id: props.product?.id,
});

// quantity
const increment = () => {
    form.quantity++;
};
const decrement = () => {
    if (form.quantity > 1) form.quantity--;
};

// price
const price = computed(() => props.product?.discount_price || 0);
const subtotal = computed(() => price.value * form.quantity);
const total = computed(() => subtotal.value);

// payment change loader
const changePayment = (method) => {
    loading.value = true;
    form.payment_method = method;

    setTimeout(() => {
        loading.value = false;
    }, 400);
};

// submit
const submit = () => {
    form.post("/order", {
        onStart: () => (loading.value = true),
        onFinish: () => (loading.value = false),
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <FlashMessage
        v-if="$page.props.flash?.status"
        :message="$page.props.flash.status"
        type="success"
    />
    <div class="pb-10" id="order">
        <div class="m-10 border-2 rounded border-green-600 p-3">
            <h1 class="text-center text-2xl text-green-600">
                অর্ডার করতে নিচের ফর্মটি পূরন করুন
            </h1>
            <form @submit.prevent="submit">
                <div class="flex gap-16 mt-10">
                    <div class="w-1/2">
                        <h3 class="text-xl mb-7">Billing details</h3>
                        <div class="mb-6">
                            <label for="name" class="form-label"
                                >আপনার নাম <sup>*</sup></label
                            >
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                placeholder="আপনার নাম"
                                class="form-input"
                                id="name"
                            />
                            <div
                                v-if="form.errors.name"
                                class="text-red-500 text-sm"
                            >
                                {{ form.errors.name }}
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="country" class="form-label"
                                >Country / Region <sup>*</sup></label
                            >
                            <select
                                v-model="form.country"
                                class="p-2 w-full border rounded"
                                id="country"
                            >
                                <option value="">---Select Country---</option>
                                <option value="bangladesh">Bangladesh</option>
                            </select>
                            <div
                                v-if="form.errors.country"
                                class="text-red-500 text-sm"
                            >
                                {{ form.errors.country }}
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="location" class="form-label"
                                >আপনার সম্পূর্ণ ঠিকানা <sup>*</sup></label
                            >
                            <input
                                v-model="form.address"
                                type="text"
                                required
                                placeholder="আপনার সম্পূর্ণ ঠিকানা"
                                class="form-input"
                                id="location"
                            />
                            <div
                                v-if="form.errors.address"
                                class="text-red-500 text-sm"
                            >
                                {{ form.errors.address }}
                            </div>
                        </div>
                        <div class="mb-6">
                            <label for="number" class="form-label"
                                >আপনার ফোন নাম্বারটি লেখুন <sup>*</sup></label
                            >
                            <input
                                v-model="form.phone"
                                type="number"
                                required
                                placeholder="আপনার ফোন নাম্বারটি লেখুন"
                                class="form-input"
                                id="number"
                            />
                            <div
                                v-if="form.errors.phone"
                                class="text-red-500 text-sm"
                            >
                                {{ form.errors.phone }}
                            </div>
                        </div>
                        <div class="py-6">
                            <h3 class="text-xl mb-3">Your Product</h3>
                            <div class="p-4 bg-slate-300 rounded">
                                <table class="w-full">
                                    <thead>
                                        <tr
                                            class="border-b pb-3 border-slate-400"
                                        >
                                            <th>Product</th>
                                            <th></th>
                                            <th></th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input
                                                    type="checkbox"
                                                    checked
                                                />
                                            </td>
                                            <td></td>
                                            <td class="font-semibold">
                                                <div
                                                    class="flex gap-2 items-center"
                                                >
                                                    <img
                                                        v-if="product?.image"
                                                        :src="`/storage/${product.image}`"
                                                        class="w-15 h-15"
                                                    />
                                                    {{ props.product?.name }} X
                                                    {{ form.quantity }}
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div
                                                    class="border rounded p-1 inline-block"
                                                >
                                                    <button
                                                        type="button"
                                                        @click="decrement"
                                                        class="px-2 py-1"
                                                    >
                                                        -
                                                    </button>

                                                    <span
                                                        class="bg-white px-2 py-1.5"
                                                    >
                                                        {{ form.quantity }}
                                                    </span>

                                                    <button
                                                        type="button"
                                                        @click="increment"
                                                        class="px-2 py-1"
                                                    >
                                                        +
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                ৳ {{ subtotal }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="w-1/2">
                        <h3 class="text-xl mb-7">Your order</h3>
                        <table class="w-full">
                            <tr class="border-b border-dotted">
                                <td class="pb-3">Product</td>
                                <td class="pb-3">Subtotal</td>
                            </tr>
                            <tr class="border-b border-dotted">
                                <td class="pb-3">
                                    <div class="flex gap-2 items-center">
                                        <img
                                            v-if="product?.image"
                                            :src="`/storage/${product.image}`"
                                            class="w-15 h-15"
                                        />
                                        {{ props.product?.name }} X
                                        {{ form.quantity }}
                                    </div>
                                </td>
                                <td class="pb-3">
                                    {{ subtotal }}
                                </td>
                            </tr>
                            <tr class="border-b border-dotted">
                                <td class="pb-3">Subtotal</td>
                                <td class="pb-3">
                                    {{ subtotal }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pb-3">Total</td>
                                <td class="pb-3">
                                    {{ total }}
                                </td>
                            </tr>
                        </table>
                        <div class="p-4 bg-slate-300 rounded mt-4">
                            <div class="mb-3">
                                <label class="form-label pb-2">
                                    <input
                                        type="radio"
                                        value="cod"
                                        :checked="form.payment_method === 'cod'"
                                        @change="changePayment('cod')"
                                    />
                                    Cash on delivery
                                </label>
                                <div
                                    v-if="form.payment_method === 'cod'"
                                    class="p-3 relative bg-slate-400 rounded"
                                >
                                    <div
                                        class="w-5 h-5 absolute top-[-10px] rotate-45 bg-slate-400 left-5"
                                    ></div>
                                    <span class="text-white text-sm"
                                        >Pay with cash upon delivery.</span
                                    >
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label pb-2">
                                    <div class="flex gap-3 items-center">
                                        <input
                                            type="radio"
                                            value="bkash"
                                            :checked="
                                                form.payment_method === 'bkash'
                                            "
                                            @change="changePayment('bkash')"
                                        />
                                        bKash
                                        <img
                                            width="60"
                                            class="inline"
                                            src="../../../../public/storage/images/bkash.png"
                                            alt=""
                                        />
                                    </div>
                                </label>
                                <div
                                    v-if="form.payment_method === 'bkash'"
                                    class="p-3 relative bg-slate-400 rounded text-sm text-white"
                                >
                                    <div
                                        class="w-5 h-5 absolute top-[-10px] rotate-45 bg-slate-400 left-5"
                                    ></div>
                                    <span class="font-normal block mb-2"
                                        >bKash payment Gateway</span
                                    >
                                    <span class="font-normal block mb-2"
                                        >bKash Number : 01637384782</span
                                    >
                                    <span class="font-normal block mb-2"
                                        >bKash Number :
                                        <input
                                            v-model="form.trx_number"
                                            type="text"
                                            class="border p-1 rounded"
                                            placeholder="01xxxxxxxx"
                                    /></span>
                                    <span class="font-normal block mb-2"
                                        >bKash Transaction ID :
                                        <input
                                            v-model="form.trx_id"
                                            type="text"
                                            class="border p-1 rounded"
                                            placeholder="K87H546vgjbJP"
                                    /></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label pb-2">
                                    <div class="flex gap-3 items-center">
                                        <input
                                            type="radio"
                                            value="rocket"
                                            :checked="
                                                form.payment_method === 'rocket'
                                            "
                                            @change="changePayment('rocket')"
                                        />
                                        Rocket
                                        <img
                                            width="60"
                                            class="inline"
                                            src="../../../../public/storage/images/rocket.png"
                                            alt=""
                                        />
                                    </div>
                                </label>
                                <div
                                    v-if="form.payment_method === 'rocket'"
                                    class="p-3 relative bg-slate-400 rounded text-sm text-white"
                                >
                                    <div
                                        class="w-5 h-5 absolute top-[-10px] rotate-45 bg-slate-400 left-5"
                                    ></div>
                                    <span class="font-normal block mb-2"
                                        >Rocket payment Gateway</span
                                    >
                                    <span class="font-normal block mb-2"
                                        >Rocket Number : 01637384782</span
                                    >
                                    <span class="font-normal block mb-2"
                                        >Rocket Number :
                                        <input
                                            v-model="form.trx_number"
                                            type="text"
                                            class="border p-1 rounded"
                                            placeholder="01xxxxxxxx"
                                    /></span>
                                    <span class="font-normal block mb-2"
                                        >Rocket Transaction ID :
                                        <input
                                            v-model="form.trx_id"
                                            type="text"
                                            class="border p-1 rounded"
                                            placeholder="K87H546vgjbJP"
                                    /></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label pb-2">
                                    <div class="flex gap-3 items-center">
                                        <input
                                            type="radio"
                                            value="nagad"
                                            :checked="
                                                form.payment_method === 'nagad'
                                            "
                                            @change="changePayment('nagad')"
                                        />
                                        Nagod
                                        <img
                                            width="60"
                                            class="inline"
                                            src="../../../../public/storage/images/nagad.png"
                                            alt=""
                                        />
                                    </div>
                                </label>
                                <div
                                    v-if="form.payment_method === 'nagad'"
                                    class="p-3 relative bg-slate-400 rounded text-sm text-white"
                                >
                                    <div
                                        class="w-5 h-5 absolute top-[-10px] rotate-45 bg-slate-400 left-5"
                                    ></div>
                                    <span class="font-normal block mb-2"
                                        >Nagod payment Gateway</span
                                    >
                                    <span class="font-normal block mb-2"
                                        >Nagod Number : 01637384782</span
                                    >
                                    <span class="font-normal block mb-2"
                                        >Nagod Number :
                                        <input
                                            v-model="form.trx_number"
                                            type="text"
                                            class="border p-1 rounded"
                                            placeholder="01xxxxxxxx"
                                    /></span>
                                    <span class="font-normal block mb-2"
                                        >Nagod Transaction ID :
                                        <input
                                            v-model="form.trx_id"
                                            type="text"
                                            class="border p-1 rounded"
                                            placeholder="K87H546vgjbJP"
                                    /></span>
                                </div>
                            </div>
                        </div>
                        <span class="text-xs py-5 block"
                            >Your personal data will be used to process your
                            order, support your experience throughout this
                            website, and for other purposes described in our
                            <a href="" class="text-blue-500"
                                >privacy policy.</a
                            ></span
                        >
                        <button
                            type="submit"
                            :disabled="loading"
                            class="text-white font-bold w-full p-5 rounded bg-green-500"
                        >
                            <span v-if="loading">Processing...</span>
                            <span v-else>Place Order ৳ {{ total }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
p {
    font-weight: 600;
}
h1,
h2 {
    font-weight: 900;
}
h3 {
    font-weight: 700;
}
th,
td {
    border: none !important;
}
th {
    padding-bottom: 10px;
}
td {
    padding-top: 10px;
}
</style>
