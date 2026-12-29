import { ref, onBeforeUnmount } from 'vue';

export function useImagePreview() {
    const preview = ref<string | null>(null);

    function handleImageChange(
        event: Event,
        onFileSelected: (file: File | null) => void,
    ) {
        const target = event.target as HTMLInputElement;
        const file = target.files?.[0] ?? null;

        onFileSelected(file);

        if (preview.value) {
            URL.revokeObjectURL(preview.value);
        }

        preview.value = file ? URL.createObjectURL(file) : null;
    }

    function clearPreview() {
        if (preview.value) {
            URL.revokeObjectURL(preview.value);
            preview.value = null;
        }
    }

    onBeforeUnmount(clearPreview);

    return {
        preview,
        handleImageChange,
        clearPreview,
    };
}
