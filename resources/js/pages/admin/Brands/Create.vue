<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import admin from '@/routes/admin';
import 'primeicons/primeicons.css'
import BrandForm from '@/components/BrandForm.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Brands',
                href: admin.brands.index(),
            },
            {
                title: 'Add Brand',
                href: "#",
            }
        ],
    },
});

const form = useForm({
    name: '',
    slug: '',
    logo: null as File | null,
});

//submit to store()
function submit() {
    form.post(admin.brands.store().url, {
        forceFormData: true,
    });
}

</script>

<template>
    <Head title="Add Brand" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <BrandForm
            :form="form"
            title="Add Brand"
            description="Create a new brand for your store."
            submit-label="Save Brand"
            @submit="submit"
        />
    </div>
</template>
