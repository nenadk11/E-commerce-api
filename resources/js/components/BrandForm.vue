
<script setup lang="ts">
import { computed, toRef } from 'vue';
import { Link, type InertiaForm } from '@inertiajs/vue3';
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';

import admin from '@/routes/admin';
import { useFileUpload } from '@/composables/useFileUpload';
import { useSlug } from '@/composables/useSlug';
import type { Brand, BrandFormData } from '@/types/brands';

const props = defineProps<{
    form: InertiaForm<BrandFormData>;
    brand?: Brand;
    title: string;
    description: string;
    submitLabel: string;
}>();

const emit = defineEmits<{
    submit: [];
}>();

const isEditing = computed(() => !!props.brand);

const { handleSlugInput, regenerateSlug } = useSlug(
    toRef(props.form, 'name'),
    toRef(props.form, 'slug'),
);

const {
    preview: logoPreview,
    handleChange: handleLogoChange,
} = useFileUpload((file) => {
    props.form.logo = file;
});

</script>

<template>
    <div class="mx-auto w-full max-w-5xl">
        <div class="mb-6">
            <h1 class="text-xl font-semibold">{{ title }}</h1>
            <p class="text-sm text-muted-foreground">
                {{ description }}
            </p>
        </div>

        <form @submit.prevent="emit('submit')" class="space-y-5">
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
                        PNG, JPG or WebP (max. 2 MB)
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

                <div v-else-if="isEditing && brand?.logo_path" class="mt-3">
                    <p class="mb-2 text-sm font-medium">
                        Current Logo
                    </p>

                    <img
                        :src="`/storage/${brand.logo_path}`"
                        alt="Current brand logo"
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
                    :label="submitLabel"
                    icon="pi pi-check"
                    type="submit"
                    :loading="form.processing"
                    :disabled="form.processing"
                />
            </div>
        </form>
    </div>
</template>

