<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Tag from 'primevue/tag';
import { formatVnd } from '@/Components/Admin/formatVnd.js';

const statusLabels = {
    pending: 'Chờ xử lý',
    confirmed: 'Đã xác nhận',
    shipping: 'Đang giao',
    completed: 'Hoàn thành',
    cancelled: 'Đã huỷ',
};

const statusSeverity = {
    pending: 'warn',
    confirmed: 'info',
    shipping: 'info',
    completed: 'success',
    cancelled: 'danger',
};

defineProps({
    orders: { type: Object, required: true },
});
</script>

<template>
    <Head title="Đơn hàng" />

    <AdminLayout>
        <template #title>Đơn hàng</template>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <DataTable :value="orders.data" striped-rows>
                <Column field="code" header="Mã đơn" />
                <Column field="customer_name" header="Khách hàng" />
                <Column field="customer_phone" header="SĐT" />
                <Column header="Tổng">
                    <template #body="{ data }">{{ formatVnd(data.total) }}</template>
                </Column>
                <Column header="Trạng thái">
                    <template #body="{ data }">
                        <Tag :value="statusLabels[data.status] || data.status" :severity="statusSeverity[data.status] || 'secondary'" />
                    </template>
                </Column>
                <Column header="">
                    <template #body="{ data }">
                        <Link :href="route('admin.orders.show', data.id)" class="text-amber-600 hover:underline text-sm">Chi tiết</Link>
                    </template>
                </Column>
            </DataTable>
        </div>
    </AdminLayout>
</template>
