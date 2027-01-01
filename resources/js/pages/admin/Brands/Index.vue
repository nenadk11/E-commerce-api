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
import { Link, router } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import ConfirmDialog from 'primevue/confirmdialog';
import InputText from 'primevue/inputtext';
import { ref, watch, onBeforeUnmount } from 'vue';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';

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

const props = defineProps<{
    brands: Pagination<Brand>;
    search: string | null;
}>();

const confirm = useConfirm();

const search = ref(props.search ?? '');

let searchTimeout: ReturnType<typeof setTimeout>;

watch(search, (value) => {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        router.get(
            admin.brands.index().url,
            {
                search: value || undefined,
                page: 1,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }, 300);
});

onBeforeUnmount(() => clearTimeout(searchTimeout));

function deleteBrand(id: number) {
    confirm.require({
        message: 'Are you sure you want to delete this brand?',
        header: 'Delete Brand',
        icon: 'pi pi-exclamation-triangle',
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true,
        },
        acceptProps: {
            label: 'Delete',
            severity: 'danger',
        },
        accept: () => {
            router.delete(admin.brands.destroy(id).url);
        },
    });
}
</script>

<template>
    <ConfirmDialog />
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
                <div class="flex items-center justify-between gap-4 px-3">
                    <IconField>
                        <InputIcon class="pi pi-search" />
                        <InputText
                            v-model="search"
                            placeholder="Search brands..."
                            size="small"
                            class="w-64"
                        />
                    </IconField>

                    <Link :href="admin.brands.create().url">
                        <Button
                            icon="pi pi-plus"
                            size="small"
                            label="Add New"
                        />
                    </Link>
                </div>
            </template>

            <template #empty>
                <div class="flex flex-col items-center justify-center gap-2 py-8">
                    <i class="pi pi-search-minus text-2xl text-muted-color"></i>
                    <span class="text-medium text-muted-color">
                        No brands match your search "{{ search }}".
                    </span>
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
            <Column header="Last Updated">
                <template #body="{ data }">
                    {{ new Date(data.updated_at).toLocaleDateString('sr-RS') }}
                </template>
            </Column>

            <Column header="Actions">
                <template #body="{ data }">
                    <div class="flex items-center gap-2">

                        <Link :href="admin.brands.edit(data.id).url">
                            <Button
                                icon="pi pi-pencil"
                                text
                                rounded
                                size="small"
                                v-tooltip.top="'Edit Brand'"
                            />
                        </Link>

                        <Button
                            icon="pi pi-trash"
                            severity="danger"
                            text
                            rounded
                            size="small"
                            v-tooltip.top="'Delete Brand'"
                            @click="deleteBrand(data.id)"
                        />
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
</template>
