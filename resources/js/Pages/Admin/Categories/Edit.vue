<script setup>
import Form from './Form.vue';

defineProps({
    category: { type: Object, required: true },
});
</script>

<template>
    <Form :category="category" />
</template>
