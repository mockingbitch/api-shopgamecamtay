<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    stats: { type: Object, required: true },
});

const cards = computed(() => [
    { label: 'Sản phẩm', value: props.stats.products, icon: 'pi pi-box', color: 'text-gray-900' },
    { label: 'Đang bán', value: props.stats.active_products, icon: 'pi pi-check-circle', color: 'text-emerald-600' },
    { label: 'Danh mục', value: props.stats.categories, icon: 'pi pi-tags', color: 'text-gray-900' },
    { label: 'Thương hiệu', value: props.stats.brands, icon: 'pi pi-bookmark', color: 'text-gray-900' },
    { label: 'Đơn hàng', value: props.stats.orders, icon: 'pi pi-shopping-cart', color: 'text-gray-900' },
    { label: 'Đơn chờ xử lý', value: props.stats.pending_orders, icon: 'pi pi-clock', color: 'text-amber-600' },
    { label: 'Sắp hết hàng (<5)', value: props.stats.low_stock, icon: 'pi pi-exclamation-triangle', color: 'text-red-600' },
]);
</script>

<template>
    <Head title="Bảng điều khiển" />

    <AdminLayout>
        <template #title>Bảng điều khiển</template>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="c in cards" :key="c.label" class="bg-white rounded-xl shadow-sm p-5 flex items-start justify-between">
                <div>
                    <div class="text-sm text-gray-500">{{ c.label }}</div>
                    <div class="mt-2 text-3xl font-semibold" :class="c.color">{{ c.value }}</div>
                </div>
                <i :class="c.icon" class="text-2xl text-gray-300" />
            </div>
        </div>
    </AdminLayout>
</template>
