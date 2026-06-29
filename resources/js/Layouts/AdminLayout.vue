<script setup>
import { computed, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';
import Toast from 'primevue/toast';

const page = usePage();
const toast = useToast();

const user = computed(() => page.props.auth?.user);
const appName = computed(() => page.props.appName || 'ShopGameTayCam');
const path = computed(() => page.url.split('?')[0]);

const nav = [
    { label: 'Bảng điều khiển', href: '/admin', icon: 'pi pi-home', exact: true },
    { label: 'Sản phẩm', href: '/admin/products', icon: 'pi pi-box' },
    { label: 'Danh mục', href: '/admin/categories', icon: 'pi pi-tags' },
    { label: 'Thương hiệu', href: '/admin/brands', icon: 'pi pi-bookmark' },
    { label: 'Đơn hàng', href: '/admin/orders', icon: 'pi pi-shopping-cart' },
];

function isActive(item) {
    return item.exact ? path.value === item.href : path.value.startsWith(item.href);
}

function logout() {
    router.post('/logout');
}

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) {
            toast.add({ severity: 'success', summary: 'Thành công', detail: flash.success, life: 3000 });
        }
        if (flash?.error) {
            toast.add({ severity: 'error', summary: 'Lỗi', detail: flash.error, life: 4000 });
        }
    },
    { immediate: true, deep: true },
);
</script>

<template>
    <div class="min-h-screen flex bg-gray-100">
        <ConfirmDialog />
        <Toast position="top-right" />

        <!-- Sidebar -->
        <aside class="w-64 shrink-0 bg-gray-900 text-gray-100 flex flex-col">
            <div class="h-16 flex items-center px-6 text-lg font-semibold border-b border-white/10">
                {{ appName }}
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <Link
                    v-for="item in nav"
                    :key="item.href"
                    :href="item.href"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition"
                    :class="isActive(item) ? 'bg-amber-500 text-white' : 'text-gray-300 hover:bg-white/10'"
                >
                    <i :class="item.icon" />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>
            <div class="px-6 py-3 text-xs text-gray-500 border-t border-white/10">
                {{ user?.name }}
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b flex items-center justify-between px-6">
                <h1 class="text-lg font-semibold text-gray-800">
                    <slot name="title">Bảng điều khiển</slot>
                </h1>
                <div class="flex items-center gap-4 text-sm">
                    <Link href="/profile" class="text-gray-600 hover:text-gray-900">
                        <i class="pi pi-user mr-1" />{{ user?.name }}
                    </Link>
                    <button type="button" class="text-red-600 hover:underline" @click="logout">
                        <i class="pi pi-sign-out mr-1" />Đăng xuất
                    </button>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-auto">
                <div class="flex items-center justify-between mb-4">
                    <slot name="header" />
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>
