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

const props = defineProps({
    category: { type: Object, default: null },
});

const isEdit = !!props.category;

const form = useForm({
    name: props.category?.name ?? { vi: '', en: '' },
    description: props.category?.description ?? { vi: '', en: '' },
    meta_title: props.category?.meta_title ?? { vi: '', en: '' },
    meta_description: props.category?.meta_description ?? { vi: '', en: '' },
    slug: props.category?.slug ?? '',
    image: null,
    remove_image: false,
    is_active: props.category?.is_active ?? true,
    sort_order: props.category?.sort_order ?? 0,
});

function submit() {
    if (isEdit) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.categories.update', props.category.id), {
            forceFormData: true,
        });
    } else {
        form.post(route('admin.categories.store'), { forceFormData: true });
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa danh mục' : 'Thêm danh mục'" />

    <AdminLayout>
        <template #title>{{ isEdit ? 'Sửa danh mục' : 'Thêm danh mục' }}</template>

        <form class="max-w-3xl space-y-6" @submit.prevent="submit">
            <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                <TranslatableField v-model="form.name" label="Tên danh mục *" :error="form.errors['name.vi']" />
                <TranslatableField v-model="form.description" label="Mô tả" multiline />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel value="Slug *" />
                        <TextInput v-model="form.slug" class="w-full" />
                        <InputError :message="form.errors.slug" />
                    </div>
                    <div>
                        <InputLabel value="Thứ tự" />
                        <TextInput v-model.number="form.sort_order" type="number" min="0" class="w-full" />
                    </div>
                </div>

                <div>
                    <InputLabel value="Ảnh" />
                    <img v-if="category?.image_url && !form.remove_image" :src="category.image_url" alt="" class="mb-2 h-24 rounded object-cover" />
                    <input type="file" accept="image/*" class="block w-full text-sm" @change="form.image = $event.target.files[0]" />
                    <label v-if="category?.image_url" class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                        <Checkbox v-model:checked="form.remove_image" /> Xoá ảnh hiện tại
                    </label>
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <Checkbox v-model:checked="form.is_active" /> Hiển thị
                </label>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                <h3 class="font-medium text-gray-800">SEO</h3>
                <TranslatableField v-model="form.meta_title" label="Meta title" />
                <TranslatableField v-model="form.meta_description" label="Meta description" multiline />
            </div>

            <div class="flex gap-3">
                <PrimaryButton :disabled="form.processing">{{ isEdit ? 'Lưu' : 'Tạo' }}</PrimaryButton>
                <Link :href="route('admin.categories.index')">
                    <SecondaryButton type="button">Huỷ</SecondaryButton>
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
