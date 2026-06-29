<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Tag from 'primevue/tag';
import Button from 'primevue/button';
import { formatVnd } from '@/Components/Admin/formatVnd.js';

defineProps({
    products: { type: Object, required: true },
});
</script>

<template>
    <Head title="Sản phẩm" />

    <AdminLayout>
        <template #title>Sản phẩm</template>
        <template #header>
            <Link :href="route('admin.products.create')">
                <Button label="Thêm sản phẩm" icon="pi pi-plus" />
            </Link>
        </template>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <DataTable :value="products.data" striped-rows>
                <Column header="Ảnh" style="width: 4rem">
                    <template #body="{ data }">
                        <img v-if="data.image_url" :src="data.image_url" alt="" class="h-10 w-10 rounded object-cover" />
                        <span v-else class="text-gray-300">—</span>
                    </template>
                </Column>
                <Column field="name" header="Tên" />
                <Column field="slug" header="Slug" />
                <Column header="Giá">
                    <template #body="{ data }">{{ formatVnd(data.final_price) }}</template>
                </Column>
                <Column field="stock" header="Kho" />
                <Column header="Trạng thái">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Đang bán' : 'Ẩn'" :severity="data.is_active ? 'success' : 'secondary'" />
                    </template>
                </Column>
                <Column header="" style="width: 6rem">
                    <template #body="{ data }">
                        <Link :href="route('admin.products.edit', data.id)" class="text-amber-600 hover:underline text-sm">
                            Sửa
                        </Link>
                    </template>
                </Column>
            </DataTable>
        </div>

        <div v-if="products.links?.length > 3" class="mt-4 flex flex-wrap gap-2">
            <Link
                v-for="link in products.links"
                :key="link.label"
                :href="link.url || '#'"
                class="px-3 py-1 rounded text-sm"
                :class="link.active ? 'bg-amber-500 text-white' : 'bg-white text-gray-700'"
                v-html="link.label"
            />
        </div>
    </AdminLayout>
</template>
