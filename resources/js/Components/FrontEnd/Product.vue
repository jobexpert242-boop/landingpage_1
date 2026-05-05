<script setup>
const props = defineProps({
    product: Object,
});
</script>

<template>
    <div class="pb-1" id="why">
        <div class="m-10 border">
            <div class="bg-green-600 w-full p-4 text-center">
                <h1 class="text-3xl text-white">
                    সুবিধা ও বৈশিষ্ট্যের বিস্তারিতঃ
                </h1>
            </div>
            <div class="p-3">
                <p class="text-lg leading-7 text-gray-700" v-html="props.product?.facility">
                </p>
            </div>
        </div>
        <div class="m-10 border">
            <div class="bg-green-600 w-full p-4 text-center">
                <h1 class="text-3xl text-white">WHY USE OUR PRODUCT?</h1>
            </div>
            <div class="p-3">
                <p class="text-lg leading-7 text-gray-700" v-html="props.product?.why_us_product">
                    
                </p>
            </div>
        </div>
        <div class="m-10">
            <div class="bg-green-600 w-full p-4 text-center">
                <h1 class="text-3xl text-white">
                    যে কোন প্রয়োজনে যোগাযোগ করুন {{ props.product?.phone }}
                </h1>
            </div>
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
</style>
