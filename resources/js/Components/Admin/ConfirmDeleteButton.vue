<script setup>
import { useConfirm } from 'primevue/useconfirm';
import Button from 'primevue/button';

const props = defineProps({
    label: { type: String, default: 'Xoá' },
    message: { type: String, default: 'Bạn có chắc muốn xoá mục này?' },
});

const emit = defineEmits(['confirm']);
const confirm = useConfirm();

function ask() {
    confirm.require({
        message: props.message,
        header: 'Xác nhận',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Huỷ',
        acceptLabel: 'Xoá',
        acceptClass: 'p-button-danger',
        accept: () => emit('confirm'),
    });
}
</script>

<template>
    <Button type="button" :label="label" icon="pi pi-trash" severity="danger" text @click="ask" />
</template>
