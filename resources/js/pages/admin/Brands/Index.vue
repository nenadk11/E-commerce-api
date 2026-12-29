<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import admin from '@/routes/admin';
import { Brand } from '@/types/brands';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import { Pagination } from '@/types/pagination';
import { usePagination } from '@/composables/usePagination';
import Button from 'primevue/button';
import 'primeicons/primeicons.css'
import { Link } from '@inertiajs/vue3';

const { onPageChange } = usePagination(admin.brands.index().url);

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

defineProps<{
    brands: Pagination<Brand>;
}>();
</script>

<template>
    <Head title="Brands" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <DataTable
            :value="brands.data"
            dataKey="id"
            paginator
            lazy
            :first="(brands.current_page - 1) * brands.per_page"
            :rows="8"
            :totalRecords="brands.total"
            @page="onPageChange"
            class="text-sm"
        >
            <template #header>
                <div class="pl-3">
                    <Link :href="admin.brands.create().url">
                        <Button icon="pi pi-plus" size="small" label="Add Brand" />
                    </Link>
                </div>
            </template>

            <Column header="#" >
                <template #body="{ index }">
                    {{ (brands.current_page - 1) * brands.per_page + index + 1 }}
                </template>
            </Column>

            <Column header="Logo" >
                <template #body="{ data }">
                    <img
                        v-if="data.logo_path"
                        :src="`/storage/${data.logo_path}`"
                        :alt="data.name"
                        class="h-10 w-10 object-contain"
                    />

                    <div
                        v-else
                        class="flex h-10 w-10 items-center justify-center rounded-md bg-muted"
                    >
                        <ImageIcon class="h-5 w-5 text-muted-foreground" />
                    </div>
                </template>
            </Column>

            <Column field="name" header="Name" />
            <Column header="Added">
                <template #body="{ data }">
                    {{ new Date(data.created_at).toLocaleDateString('sr-RS') }}
                </template>
            </Column>

            <Column header="Actions">
                <template #body="{ data }">
                    {{ data.id }}
                    <!-- Edit / Delete -->
                </template>
            </Column>
        </DataTable>
    </div>
</template>
