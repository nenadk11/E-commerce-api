<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import admin from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Customers',
                href: admin.customers.index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Customers" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <h1>Customers</h1>
    </div>
</template>
