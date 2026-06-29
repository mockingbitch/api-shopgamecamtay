<script setup>
import Form from './Form.vue';

defineProps({
    categories: { type: Array, required: true },
    brands: { type: Array, required: true },
    product: { type: Object, required: true },
});
</script>

<template>
    <Form :categories="categories" :brands="brands" :product="product" />
</template>
