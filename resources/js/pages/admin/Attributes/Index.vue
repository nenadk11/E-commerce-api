<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import admin from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Attributes',
                href: admin.attributes.index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Attributes" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <h1>Attributes</h1>
    </div>
</template>
