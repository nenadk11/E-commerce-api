import { router } from '@inertiajs/vue3';

export function usePagination(url: string) {
    function onPageChange(event: { page: number }) {
        router.get(
            url,
            {
                page: event.page + 1,
            },
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    }

    return { onPageChange };
}
