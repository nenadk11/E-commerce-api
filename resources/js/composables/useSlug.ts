import { ref, watch, type Ref } from 'vue';
import { generateSlug } from '@/lib/slug';

export function useSlug(
    source: Ref<string>,
    target: Ref<string>,
) {
    const slugManuallyEdited = ref(false);

    watch(source, (value) => {
        if (!slugManuallyEdited.value) {
            target.value = generateSlug(value);
        }
    });

    function handleSlugInput() {
        slugManuallyEdited.value = true;
    }

    function regenerateSlug() {
        slugManuallyEdited.value = false;
        target.value = generateSlug(source.value);
    }

    return {
        slugManuallyEdited,
        handleSlugInput,
        regenerateSlug,
    };
}
