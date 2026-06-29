<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import TranslatableField from '@/Components/Admin/TranslatableField.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Button from 'primevue/button';
import Select from 'primevue/select';

const props = defineProps({
    categories: { type: Array, default: () => [] },
    brands: { type: Array, default: () => [] },
    product: { type: Object, default: null },
});

const isEdit = !!props.product;

const form = useForm({
    name: props.product?.name ?? { vi: '', en: '' },
    short_description: props.product?.short_description ?? { vi: '', en: '' },
    description: props.product?.description ?? { vi: '', en: '' },
    meta_title: props.product?.meta_title ?? { vi: '', en: '' },
    meta_description: props.product?.meta_description ?? { vi: '', en: '' },
    slug: props.product?.slug ?? '',
    sku: props.product?.sku ?? '',
    category_id: props.product?.category_id ?? null,
    brand_id: props.product?.brand_id ?? null,
    price: props.product?.price ?? 0,
    sale_price: props.product?.sale_price ?? null,
    stock: props.product?.stock ?? 0,
    condition: props.product?.condition ?? 'new',
    image: null,
    remove_image: false,
    images: props.product?.images ?? [],
    specs: props.product?.specs?.length ? props.product.specs : [{ key: '', value: '' }],
    is_active: props.product?.is_active ?? true,
    is_featured: props.product?.is_featured ?? false,
});

function addSpec() {
    form.specs.push({ key: '', value: '' });
}

function removeSpec(index) {
    form.specs.splice(index, 1);
}

function addImageUrl() {
    form.images.push('');
}

function removeImageUrl(index) {
    form.images.splice(index, 1);
}

function submit() {
    if (isEdit) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.products.update', props.product.id), {
            forceFormData: true,
        });
    } else {
        form.post(route('admin.products.store'), { forceFormData: true });
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm'" />

    <AdminLayout>
        <template #title>{{ isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm' }}</template>

        <form class="max-w-4xl space-y-6" @submit.prevent="submit">
            <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                <TranslatableField v-model="form.name" label="Tên sản phẩm *" :error="form.errors['name.vi'] || form.errors.name" />
                <TranslatableField v-model="form.short_description" label="Mô tả ngắn" multiline />
                <TranslatableField v-model="form.description" label="Mô tả chi tiết" multiline />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel value="Slug *" />
                        <TextInput v-model="form.slug" class="w-full" />
                        <InputError :message="form.errors.slug" />
                    </div>
                    <div>
                        <InputLabel value="SKU" />
                        <TextInput v-model="form.sku" class="w-full" />
                        <InputError :message="form.errors.sku" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel value="Danh mục" />
                        <Select
                            v-model="form.category_id"
                            :options="categories"
                            option-label="name"
                            option-value="id"
                            placeholder="Chọn danh mục"
                            show-clear
                            class="w-full"
                        />
                    </div>
                    <div>
                        <InputLabel value="Thương hiệu" />
                        <Select
                            v-model="form.brand_id"
                            :options="brands"
                            option-label="name"
                            option-value="id"
                            placeholder="Chọn thương hiệu"
                            show-clear
                            class="w-full"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <InputLabel value="Giá (VND) *" />
                        <TextInput v-model.number="form.price" type="number" min="0" class="w-full" />
                        <InputError :message="form.errors.price" />
                    </div>
                    <div>
                        <InputLabel value="Giá sale (VND)" />
                        <TextInput v-model.number="form.sale_price" type="number" min="0" class="w-full" />
                    </div>
                    <div>
                        <InputLabel value="Tồn kho *" />
                        <TextInput v-model.number="form.stock" type="number" min="0" class="w-full" />
                    </div>
                </div>

                <div>
                    <InputLabel value="Tình trạng *" />
                    <Select v-model="form.condition" :options="[{ label: 'Mới', value: 'new' }, { label: 'Đã qua sử dụng', value: 'used' }]" option-label="label" option-value="value" class="w-full md:w-64" />
                </div>

                <div>
                    <InputLabel value="Ảnh chính" />
                    <img v-if="product?.image_url && !form.remove_image" :src="product.image_url" alt="" class="mb-2 h-24 rounded object-cover" />
                    <input type="file" accept="image/*" class="block w-full text-sm" @change="form.image = $event.target.files[0]" />
                    <label v-if="product?.image_url" class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                        <Checkbox v-model:checked="form.remove_image" /> Xoá ảnh hiện tại
                    </label>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <InputLabel value="Gallery (URL)" />
                        <Button type="button" label="Thêm URL" icon="pi pi-plus" size="small" text @click="addImageUrl" />
                    </div>
                    <div v-for="(url, i) in form.images" :key="i" class="mt-2 flex gap-2">
                        <TextInput v-model="form.images[i]" class="flex-1" placeholder="https://..." />
                        <Button type="button" icon="pi pi-times" severity="secondary" text @click="removeImageUrl(i)" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <InputLabel value="Thông số kỹ thuật" />
                        <Button type="button" label="Thêm dòng" icon="pi pi-plus" size="small" text @click="addSpec" />
                    </div>
                    <div v-for="(row, i) in form.specs" :key="i" class="mt-2 grid grid-cols-2 gap-2">
                        <TextInput v-model="row.key" placeholder="Tên thông số" />
                        <div class="flex gap-2">
                            <TextInput v-model="row.value" class="flex-1" placeholder="Giá trị" />
                            <Button type="button" icon="pi pi-times" severity="secondary" text @click="removeSpec(i)" />
                        </div>
                    </div>
                </div>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2 text-sm">
                        <Checkbox v-model:checked="form.is_active" /> Đang bán
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <Checkbox v-model:checked="form.is_featured" /> Nổi bật
                    </label>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                <h3 class="font-medium text-gray-800">SEO</h3>
                <TranslatableField v-model="form.meta_title" label="Meta title" />
                <TranslatableField v-model="form.meta_description" label="Meta description" multiline />
            </div>

            <div class="flex gap-3">
                <PrimaryButton :disabled="form.processing">{{ isEdit ? 'Lưu' : 'Tạo' }}</PrimaryButton>
                <Link :href="route('admin.products.index')">
                    <SecondaryButton type="button">Huỷ</SecondaryButton>
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
