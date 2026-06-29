<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Tag from 'primevue/tag';
import Button from 'primevue/button';

defineProps({
    categories: { type: Object, required: true },
});
</script>

<template>
    <Head title="Danh mục" />

    <AdminLayout>
        <template #title>Danh mục</template>
        <template #header>
            <Link :href="route('admin.categories.create')">
                <Button label="Thêm danh mục" icon="pi pi-plus" />
            </Link>
        </template>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <DataTable :value="categories.data" striped-rows>
                <Column field="name" header="Tên" />
                <Column field="slug" header="Slug" />
                <Column field="sort_order" header="Thứ tự" />
                <Column field="products_count" header="Sản phẩm" />
                <Column header="Trạng thái">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Hiện' : 'Ẩn'" :severity="data.is_active ? 'success' : 'secondary'" />
                    </template>
                </Column>
                <Column header="">
                    <template #body="{ data }">
                        <Link :href="route('admin.categories.edit', data.id)" class="text-amber-600 hover:underline text-sm">Sửa</Link>
                    </template>
                </Column>
            </DataTable>
        </div>
    </AdminLayout>
</template>
