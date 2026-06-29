<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Select from 'primevue/select';
import Tag from 'primevue/tag';
import { formatVnd } from '@/Components/Admin/formatVnd.js';

const props = defineProps({
    order: { type: Object, required: true },
    statuses: { type: Array, required: true },
});

const statusLabels = {
    pending: 'Chờ xử lý',
    confirmed: 'Đã xác nhận',
    shipping: 'Đang giao',
    completed: 'Hoàn thành',
    cancelled: 'Đã huỷ',
};

const form = useForm({
    status: props.order.status,
    note: props.order.note ?? '',
});

const statusOptions = props.statuses.map((s) => ({
    label: statusLabels[s] || s,
    value: s,
}));

function submit() {
    form.put(route('admin.orders.update', props.order.id));
}
</script>

<template>
    <Head :title="`Đơn ${order.code}`" />

    <AdminLayout>
        <template #title>Đơn hàng {{ order.code }}</template>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-medium mb-4">Sản phẩm</h3>
                    <DataTable :value="order.items" striped-rows>
                        <Column field="product_name" header="Tên" />
                        <Column header="Đơn giá">
                            <template #body="{ data }">{{ formatVnd(data.price) }}</template>
                        </Column>
                        <Column field="quantity" header="SL" />
                        <Column header="Tạm tính">
                            <template #body="{ data }">{{ formatVnd(data.subtotal) }}</template>
                        </Column>
                    </DataTable>
                    <div class="mt-4 text-right text-lg font-semibold">Tổng: {{ formatVnd(order.total) }}</div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-medium mb-3">Khách hàng</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-gray-500">Họ tên</dt><dd>{{ order.customer_name }}</dd></div>
                        <div><dt class="text-gray-500">SĐT</dt><dd>{{ order.customer_phone }}</dd></div>
                        <div><dt class="text-gray-500">Email</dt><dd>{{ order.customer_email || '—' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-gray-500">Địa chỉ giao</dt><dd>{{ order.shipping_address || '—' }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 h-fit">
                <h3 class="font-medium mb-4">Cập nhật trạng thái</h3>
                <form class="space-y-4" @submit.prevent="submit">
                    <div>
                        <InputLabel value="Trạng thái" />
                        <Select v-model="form.status" :options="statusOptions" option-label="label" option-value="value" class="w-full" />
                    </div>
                    <div>
                        <InputLabel value="Ghi chú nội bộ" />
                        <textarea v-model="form.note" rows="4" class="w-full rounded-md border-gray-300 shadow-sm" />
                    </div>
                    <PrimaryButton :disabled="form.processing">Lưu</PrimaryButton>
                </form>
                <div class="mt-4">
                    <Link :href="route('admin.orders.index')" class="text-sm text-gray-600 hover:underline">← Quay lại danh sách</Link>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
