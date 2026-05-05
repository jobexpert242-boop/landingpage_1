<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import Pagination from "@/Shared/Pagination.vue";
import SearchFilter from "@/Shared/SearchFilter.vue";
import { onMounted, onUnmounted, ref } from "vue";
import { route } from "ziggy-js";

const props = defineProps({
    orders: Object,
    search: String,
});

// search start
const search = ref(props.search || "");

// search place holder type
const animatedPlaceholder = ref("");

const placeholderText =
    "Search by name, phone, amount, payment, status, trx number, trx id, order id...";
let intervalId;

onMounted(() => {
    let i = 0;
    let typingForward = true;

    intervalId = setInterval(() => {
        if (typingForward) {
            animatedPlaceholder.value = placeholderText.slice(0, i + 1);
            i++;
            if (i === placeholderText.length) {
                typingForward = false;
            }
        } else {
            animatedPlaceholder.value = placeholderText.slice(0, i);
            i--;
            if (i === 0) {
                typingForward = true;
            }
        }
    }, 200);
});

onUnmounted(() => {
    clearInterval(intervalId);
});

function resetSearch() {
    search.value = "";
    router.get(
        route("order.index"),
        {},
        { preserveState: false, replace: true },
    );
}
function fetchOrders() {
    router.get(
        route("order.index"),
        { search: search.value },
        { preserveState: true, replace: true },
    );
}
// search end

// update status
const updateStatus = (order, status) => {
    const form = useForm({
        status: status,
    });

    form.put(`/admin/order/${order.id}`);
};

// delete
const deleteOrder = (id) => {
    if (confirm("Are you sure?")) {
        const form = useForm({});
        form.delete(`/admin/order/${id}`);
    }
};
</script>

<template>
    <Layout>
        <FlashMessage
            v-if="$page.props.flash?.status"
            :message="$page.props.flash.status"
            type="success"
        />

        <div class="p-5 bg-white rounded shadow">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold mb-4">Orders</h2>
                <div class="w-1/2 mb-3">
                    <SearchFilter
                        v-model="search"
                        :placeholder="animatedPlaceholder"
                        @search="fetchOrders"
                        @reset="resetSearch"
                    />
                </div>
            </div>

            <table class="w-full border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border">#</th>
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Phone</th>
                        <th class="p-2 border">Total</th>
                        <th class="p-2 border">Payment</th>
                        <th class="p-2 border">Trx Number</th>
                        <th class="p-2 border">Trx Id</th>
                        <th class="p-2 border">Order Id</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-for="(order, index) in orders.data" :key="order.id">
                        <td class="p-2 border">{{ index + 1 }}</td>
                        <td class="p-2 border">{{ order.name }}</td>
                        <td class="p-2 border">{{ order.phone }}</td>
                        <td class="p-2 border">৳ {{ order.total }}</td>
                        <td class="p-2 border">{{ order.payment_method }}</td>
                        <td class="p-2 border">
                            {{ order.trx_number ?? "Cod" }}
                        </td>
                        <td class="p-2 border">{{ order.trx_id ?? "Cod" }}</td>
                        <td class="p-2 border">{{ order.order_id }}</td>

                        <!-- STATUS -->
                        <td class="p-2 border">
                            <select
                                v-model="order.status"
                                @change="updateStatus(order, order.status)"
                                class="border p-1 rounded"
                            >
                                <option>Pending</option>
                                <option>Paid</option>
                                <option>Cancelled</option>
                            </select>
                        </td>

                        <!-- ACTION -->
                        <td class="p-2 border">
                            <Link
                                :href="route('order.detailes', order.id)"
                                class="bg-indigo-500 text-white px-3 py-1 rounded mr-2"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </Link>
                            <button
                                @click="deleteOrder(order.id)"
                                class="bg-red-500 text-white px-3 py-1 rounded"
                            >
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>

                    <tr v-if="!orders.data.length">
                        <td colspan="7" class="text-center p-4">
                            No orders found
                        </td>
                    </tr>
                </tbody>
            </table>
            <Pagination :links="orders.links" />
        </div>
    </Layout>
</template>
