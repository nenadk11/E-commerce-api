<script setup lang="ts">
import { toRef } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import admin from '@/routes/admin';
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';
import { useSlug } from '@/composables/useSlug';
import { useImagePreview } from '@/composables/useImagePreview';
import 'primeicons/primeicons.css'



defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Brands',
                href: admin.brands.index(),
            },
            {
                title: 'Add Brand',
                href: admin.brands.create(),
            }
        ],
    },
});

const form = useForm({
    name: '',
    slug: '',
    logo: null as File | null,
});

//slug logic
const { handleSlugInput, regenerateSlug } = useSlug(
    toRef(form, 'name'),
    toRef(form, 'slug'),
);

//image preview logic
const {
    preview: logoPreview,
    handleImageChange,
} = useImagePreview();

function handleLogoChange(event: Event) {
    handleImageChange(event, (file) => {
        form.logo = file;
    });
}

//submit logic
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
        <div class="mx-auto w-full max-w-5xl">
            <div class="mb-6">
                <h1 class="text-xl font-semibold">Add Brand</h1>
                <p class="text-sm text-muted-foreground">
                    Create a new brand for your store.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div class="flex flex-col gap-2">
                    <label for="name" class="text-sm font-medium">
                        Brand Name
                    </label>

                    <InputText
                        id="name"
                        v-model="form.name"
                        placeholder="e.g. Samsung"
                        class="w-full"
                        :invalid="!!form.errors.name"
                        required
                    />

                    <small v-if="form.errors.name" class="text-red-500">
                        {{ form.errors.name }}
                    </small>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="slug" class="text-sm font-medium">
                        Slug
                    </label>

                    <InputText
                        id="slug"
                        v-model="form.slug"
                        @input="handleSlugInput"
                        placeholder="e.g. samsung"
                        class="w-full"
                        :invalid="!!form.errors.slug"
                        required
                    />

                    <div class="flex justify-between">
                        <small class="text-muted-foreground">
                            Automatically generated from brand name.
                        </small>

                        <button
                            type="button"
                            class="text-sm text-primary hover:underline"
                            @click="regenerateSlug"
                        >
                            Generate again
                        </button>
                    </div>

                    <small v-if="form.errors.slug" class="text-red-500">
                        {{ form.errors.slug }}
                    </small>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="logo" class="text-sm font-medium">
                        Brand Logo
                    </label>

                    <label
                        for="logo"
                        class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed p-8 transition-colors hover:bg-muted/50"
                    >
                        <i class="pi pi-cloud-upload mb-3 text-3xl text-muted-foreground"></i>

                        <span class="text-sm font-medium">
                            Click to upload logo
                        </span>

                        <span class="mt-1 text-xs text-muted-foreground">
                            PNG, JPEG, JPG or WebP (max. 2 MB)
                        </span>
                    </label>

                    <input
                        id="logo"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        @change="handleLogoChange"
                        class="hidden"
                    />

                    <small v-if="form.errors.logo" class="text-red-500">
                        {{ form.errors.logo }}
                    </small>

                    <div v-if="logoPreview" class="mt-3">
                        <p class="mb-2 text-sm font-medium">Logo Preview</p>

                        <img
                            :src="logoPreview"
                            alt="Brand logo preview"
                            class="h-28 w-28 rounded-lg border object-contain p-2"
                        />
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <Link :href="admin.brands.index().url">
                        <Button
                            label="Cancel"
                            severity="secondary"
                            outlined
                            type="button"
                        />
                    </Link>

                    <Button
                        label="Save Brand"
                        icon="pi pi-check"
                        type="submit"
                        :loading="form.processing"
                        :disabled="form.processing"
                    />
                </div>
            </form>
        </div>
    </div>
</template>
