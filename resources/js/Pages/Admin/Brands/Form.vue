<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Checkbox from '@/Components/Checkbox.vue';

const props = defineProps({
    brand: { type: Object, default: null },
});

const isEdit = !!props.brand;

const form = useForm({
    name: props.brand?.name ?? '',
    slug: props.brand?.slug ?? '',
    logo: null,
    remove_logo: false,
});

function submit() {
    if (isEdit) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.brands.update', props.brand.id), {
            forceFormData: true,
        });
    } else {
        form.post(route('admin.brands.store'), { forceFormData: true });
    }
}
</script>

<template>
    <Head :title="isEdit ? 'Sửa thương hiệu' : 'Thêm thương hiệu'" />

    <AdminLayout>
        <template #title>{{ isEdit ? 'Sửa thương hiệu' : 'Thêm thương hiệu' }}</template>

        <form class="max-w-xl bg-white rounded-xl shadow-sm p-6 space-y-4" @submit.prevent="submit">
            <div>
                <InputLabel value="Tên *" />
                <TextInput v-model="form.name" class="w-full" />
                <InputError :message="form.errors.name" />
            </div>
            <div>
                <InputLabel value="Slug *" />
                <TextInput v-model="form.slug" class="w-full" />
                <InputError :message="form.errors.slug" />
            </div>
            <div>
                <InputLabel value="Logo" />
                <img v-if="brand?.logo_url && !form.remove_logo" :src="brand.logo_url" alt="" class="mb-2 h-16 rounded object-contain" />
                <input type="file" accept="image/*" class="block w-full text-sm" @change="form.logo = $event.target.files[0]" />
                <label v-if="brand?.logo_url" class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                    <Checkbox v-model:checked="form.remove_logo" /> Xoá logo hiện tại
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <PrimaryButton :disabled="form.processing">{{ isEdit ? 'Lưu' : 'Tạo' }}</PrimaryButton>
                <Link :href="route('admin.brands.index')">
                    <SecondaryButton type="button">Huỷ</SecondaryButton>
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
