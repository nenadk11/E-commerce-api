<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import admin from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Brands',
                href: admin.brands.index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Brands" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <h1>Brands</h1>
    </div>
</template>
