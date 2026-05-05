<script setup>
import { Head, Link } from "@inertiajs/vue3";
import Header from "../Components/FrontEnd/Header.vue";
import Carousel from "../Components/FrontEnd/Carousel.vue";
import Product from "../Components/FrontEnd/Product.vue";
import Order from "../Components/FrontEnd/Order.vue";

const props = defineProps({
    product: Object,
    sliders:Array,
});
</script>

<template>
    <div>
        <Head title="Home Page" />

        <div class="container m-auto">
        <div class=" bg-white my-5 rounded shadow">
            <Header :product="product"/>
            <Carousel :product="product" :sliders="sliders"/>
            <Product :product="product"/>
            <Order :product="product"/>
        </div>
        </div>
    </div>
</template>
