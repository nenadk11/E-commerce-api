<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import admin from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Orders',
                href: admin.orders.index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Orders" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <h1>Orders</h1>
    </div>
</template>
