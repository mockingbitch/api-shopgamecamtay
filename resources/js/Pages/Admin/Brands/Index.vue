<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';

defineProps({
    brands: { type: Object, required: true },
});
</script>

<template>
    <Head title="Thương hiệu" />

    <AdminLayout>
        <template #title>Thương hiệu</template>
        <template #header>
            <Link :href="route('admin.brands.create')">
                <Button label="Thêm thương hiệu" icon="pi pi-plus" />
            </Link>
        </template>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <DataTable :value="brands.data" striped-rows>
                <Column header="Logo" style="width: 4rem">
                    <template #body="{ data }">
                        <img v-if="data.logo_url" :src="data.logo_url" alt="" class="h-8 w-8 object-contain" />
                    </template>
                </Column>
                <Column field="name" header="Tên" />
                <Column field="slug" header="Slug" />
                <Column field="products_count" header="Sản phẩm" />
                <Column header="">
                    <template #body="{ data }">
                        <Link :href="route('admin.brands.edit', data.id)" class="text-amber-600 hover:underline text-sm">Sửa</Link>
                    </template>
                </Column>
            </DataTable>
        </div>
    </AdminLayout>
</template>
