<script setup>
import { ref } from 'vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    modelValue: { type: Object, default: () => ({ vi: '', en: '' }) },
    label: { type: String, required: true },
    multiline: { type: Boolean, default: false },
    error: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);
const tab = ref('vi');

function update(locale, value) {
    emit('update:modelValue', { ...props.modelValue, [locale]: value });
}
</script>

<template>
    <div>
        <InputLabel :value="label" />
        <div class="mt-1 flex gap-2 border-b border-gray-200">
            <button
                type="button"
                class="px-3 py-1.5 text-sm border-b-2 -mb-px"
                :class="tab === 'vi' ? 'border-amber-500 text-amber-700 font-medium' : 'border-transparent text-gray-500'"
                @click="tab = 'vi'"
            >
                Tiếng Việt
            </button>
            <button
                type="button"
                class="px-3 py-1.5 text-sm border-b-2 -mb-px"
                :class="tab === 'en' ? 'border-amber-500 text-amber-700 font-medium' : 'border-transparent text-gray-500'"
                @click="tab = 'en'"
            >
                English
            </button>
        </div>
        <div class="mt-2">
            <textarea
                v-if="multiline"
                :value="modelValue[tab]"
                rows="4"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500"
                @input="update(tab, $event.target.value)"
            />
            <TextInput
                v-else
                :model-value="modelValue[tab]"
                class="w-full"
                @update:model-value="update(tab, $event)"
            />
        </div>
        <InputError class="mt-1" :message="error" />
    </div>
</template>
