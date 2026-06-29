<script setup>
import Form from './Form.vue';

defineProps({
    brand: { type: Object, required: true },
});
</script>

<template>
    <Form :brand="brand" />
</template>
