<script setup>
import { Head, Link, usePage } from "@inertiajs/vue3";
import Layout from "@/Shared/Layout.vue";
import FlashMessage from "@/Shared/FlashMessage.vue";
import Breadcrumb from "@/Shared/Breadcrumb.vue";
import { route } from "ziggy-js";

const page = usePage();
const props = defineProps({
    avatar: String,
    today: String,
    month: String,
    year: String,
});

const t = (key) => page.props.translations.messages[key] ?? key;
</script>

<template>
    <Head title="Admin Dashboard" />
    <FlashMessage
        v-if="$page.props.flash?.status"
        :message="$page.props.flash.status"
        type="success"
    />
    <FlashMessage
        v-if="$page.props.flash?.error"
        :message="$page.props.flash.error"
        type="error"
    />
    <FlashMessage
        v-if="$page.props.flash?.warning"
        :message="$page.props.flash.warning"
        type="warning"
    />
    <div>
        <Layout>
            <Breadcrumb />

            <div class="border border-gray-300 p-3 shadow-sm rounded">
                <div class="grid grid-cols-3 gap-6">
                    <!-- TODAY SALES -->
                    <div
                        class="relative p-6 rounded-xl text-white overflow-hidden shadow-lg bg-gradient-to-r from-blue-500 to-blue-700"
                    >
                        <div class="absolute right-4 top-4 text-3xl opacity-30">
                            💰
                        </div>

                        <h2 class="text-3xl font-bold">{{ today }}</h2>
                        <p class="my-2 text-sm">Today Sales</p>

                        <Link :href="route('order.index')"
                            class="mt-4 bg-white text-black px-3 py-1 rounded text-sm"
                        >
                            View All
                        </Link>
                    </div>

                    <!-- MONTH SALES -->
                    <div
                        class="relative p-6 rounded-xl text-white overflow-hidden shadow-lg bg-gradient-to-r from-green-500 to-green-700"
                    >
                        <div class="absolute right-4 top-4 text-3xl opacity-30">
                            📊
                        </div>

                        <h2 class="text-3xl font-bold">{{ month }}</h2>
                        <p class="my-2 text-sm">This Month Sales</p>

                        <Link :href="route('order.index')"
                            class="mt-4 bg-white text-black px-3 py-1 rounded text-sm"
                        >
                            View All
                        </Link>
                    </div>

                    <!-- YEAR SALES -->
                    <div
                        class="relative p-6 rounded-xl text-white overflow-hidden shadow-lg bg-gradient-to-r from-purple-500 to-purple-700"
                    >
                        <div class="absolute right-4 top-4 text-3xl opacity-30">
                            📅
                        </div>

                        <h2 class="text-3xl font-bold">{{ year }}</h2>
                        <p class="my-2 text-sm">This Year Sales</p>

                        <Link :href="route('order.index')"
                            class="mt-4 bg-white text-black px-3 py-1 rounded text-sm"
                        >
                            View All
                        </Link>
                    </div>
                </div>

                <!-- <img :src="$page.props.auth.avatar" alt="Avatar" /> -->
            </div>
        </Layout>
    </div>
</template>
