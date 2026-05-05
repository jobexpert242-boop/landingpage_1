<script setup>
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import "swiper/css/pagination";
import "swiper/css/navigation";

import { Pagination, Navigation, Autoplay } from "swiper/modules";

const props = defineProps({
    product: Object,
    sliders: Array,
});
</script>

<template>
    <div class="m-10 pb-5" id="product">
        <Swiper
            :modules="[Pagination, Navigation, Autoplay]"
            :slides-per-view="3"
            :space-between="20"
            :pagination="{ clickable: true }"
            :navigation="true"
            :autoplay="{ delay: 3000, disableOnInteraction: false }"
            class="mySwiper"
        >
            <SwiperSlide v-for="slider in sliders" :key="slider.id">
                <img
                    :src="`/storage/${slider.image}`"
                    class="w-full h-40 object-cover"
                />
            </SwiperSlide>
        </Swiper>
        <div class="text-center pt-20">
            <p class="text-lg leading-7 text-gray-700">
                আমাদের পণ্যগুলির সাথে আপনার সম্পূর্ণ সন্তুষ্টি নিশ্চিত করতে আমরা
                {{ props.product?.return_day }} দিনের রিটার্ন পলিসি অফার করি।
                যদি কোনো কারণে আপনি পণ্যটি পছন্দ না করেন বা সমস্যা অনুভব করেন,
                দয়া করে আমাদের সাথে যোগাযোগ করুন। আমরা আপনার সহায়তা করতে সবসময়
                প্রস্তুত আছি !
            </p>
        </div>
    </div>
</template>

<style scoped>
p {
    font-weight: 700;
}
</style>
