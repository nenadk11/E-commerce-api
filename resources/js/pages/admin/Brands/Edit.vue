
<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import admin from '@/routes/admin';
import BrandForm from '@/components/BrandForm.vue';
import type { Brand, BrandFormData } from '@/types/brands';

const props = defineProps<{
    brand: Brand;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Brands',
                href: admin.brands.index(),
            },
            {
                title: 'Edit Brand',
                href: "#",
            },
        ],
    },
});

const form = useForm<BrandFormData>({
    name: props.brand.name,
    slug: props.brand.slug,
    logo: null,
});

// Submit logic
function submit() {
    form
        .transform((data) => ({
            ...data,
            _method: 'PUT',
        }))
        .post(admin.brands.update(props.brand.id).url, {
            forceFormData: true,
        });
}
</script>

<template>
    <Head title="Edit Brand" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <BrandForm
            :form="form"
            :brand="props.brand"
            title="Edit Brand"
            description="Update brand information."
            submit-label="Update Brand"
            @submit="submit"
        />
    </div>
</template>
