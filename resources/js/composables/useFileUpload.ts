import { useImagePreview } from '@/composables/useImagePreview';

export function useFileUpload(
    onFileSelected: (file: File | null) => void,
) {
    const {
        preview,
        handleImageChange,
        clearPreview,
    } = useImagePreview();

    function handleChange(event: Event) {
        handleImageChange(event, onFileSelected);
    }

    return {
        preview,
        handleChange,
        clearPreview,
    };
}
