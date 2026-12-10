<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { onBeforeUnmount, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Props = {
    url: string;
    value?: string;
    placeholder: string;
    label: string;
};

const props = defineProps<Props>();

const query = ref(props.value ?? '');
const debounceMs = 300;

let lastSubmitted = props.value ?? '';
let timer: ReturnType<typeof setTimeout> | null = null;

function submit(): void {
    if (timer !== null) {
        clearTimeout(timer);
        timer = null;
    }

    if (query.value === lastSubmitted) {
        return;
    }

    lastSubmitted = query.value;

    router.get(
        props.url,
        { q: query.value || undefined },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

watch(query, () => {
    if (timer !== null) {
        clearTimeout(timer);
    }

    timer = setTimeout(submit, debounceMs);
});

watch(
    () => props.value,
    (value) => {
        const next = value ?? '';

        if (next === query.value) {
            return;
        }

        if (timer !== null) {
            clearTimeout(timer);
            timer = null;
        }

        lastSubmitted = next;
        query.value = next;
    },
);

onBeforeUnmount(() => {
    if (timer !== null) {
        clearTimeout(timer);
    }
});
</script>

<template>
    <form class="max-w-md" role="search" @submit.prevent="submit">
        <div class="flex gap-2">
            <Input
                v-model="query"
                type="search"
                :placeholder="props.placeholder"
                :aria-label="props.label"
            />
            <Button type="submit" variant="outline">Search</Button>
        </div>
    </form>
</template>
