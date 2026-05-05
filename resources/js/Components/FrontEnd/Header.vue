<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    product: Object,
});

const getEmbedUrl = (url) => {
    if (!url) return "";

    const regExp = /(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/;
    const match = url.match(regExp);

    return match ? `https://www.youtube.com/embed/${match[1]}` : url;
};
</script>

<template>
    <div class="text-center pb-10 pt-5">
        <div class="flex justify-between items-center mx-10 my-5 bg-slate-400 p-3">
            <Link :href="route('home')"
                ><img
                    :src="`/storage/${$page.props.site?.logo}`"
                    class="h-12"
                    alt="site logo"
            /></Link>

            <ul class="flex gap-5 text-2xl font-bold">
                <li><Link href="#price" class="hover:text-green-500">Price</Link></li>
                <li><Link href="#product" class="hover:text-green-500">Product</Link></li>
                <li><Link href="#why" class="hover:text-green-500">Why Us</Link></li>
                <li><Link href="#order" class="hover:text-green-500">Order</Link></li>
            </ul>
        </div>
        <h1
            class="text-4xl text-green-600 fw-bolder font-robo border-b py-2 border-b-slate-300"
        >
            {{ props.product?.heading1 }}
        </h1>
        <p class="text-2xl py-6 fw-bold font-robo">
            {{ props.product?.heading2 }}
        </p>
        <div class="video-container m-10">
            <iframe
                width="560"
                height="315"
                :src="getEmbedUrl(product?.video)"
                frameborder="0"
                allowfullscreen
            ></iframe>
        </div>
        <h1 class="text-4xl text-red-500 fw-bolder pt-2 font-hind" id="price">
            রেগুলার মূল্যঃ <del>{{ props.product?.regular_price }}</del> টাকা
        </h1>
        <h2 class="text-6xl fw-bolder py-10 font-hind">
            ডিসকাউন্ট মূল্যঃ
            <b class="text-green-600 scale">{{
                props.product?.discount_price
            }}</b>
            টাকা
        </h2>
        <p class="text-xl">
            পণ্য হাতে পেয়ে মূল্য পরিশোধ করবেন, ১টাকা ও আগ্রিম প্রদান করতে হবে
            না।
        </p>
        <div class="py-10">
            <Link
                href="#order"
                class="bg-green-600 hover:bg-green-700 p-3 rounded text-white fw-bold scale"
                >অর্ডার করুন!</Link
            >
        </div>
    </div>
</template>

<style scoped>
.video-container {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 ratio */
    height: 0;
    overflow: hidden;
}

.video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
h1,
h2 {
    font-weight: 900;
}
p {
    font-weight: 700;
}
.scale {
    display: inline-block;
    animation: skewScale 1.5s infinite ease-in-out;
}

@keyframes skewScale {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.2);
    }
    100% {
        transform: scale(1);
    }
}
</style>
