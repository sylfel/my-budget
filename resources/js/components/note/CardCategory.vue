<template>
    <Card class="gap-0 rounded-md py-0 shadow-md">
        <CardHeader class="rounded-t-md bg-primary py-1">
            <CardTitle class="text-md">
                {{ props.category.label }}
            </CardTitle>
            <CardAction>
                <Button variant="ghost" @click="onNewNote">
                    <PlusCircle />
                </Button>
            </CardAction>
        </CardHeader>
        <CardContent class="max-h-80 flex-1 overflow-auto pt-1">
            <span v-if="isLoadingNotes">Loading notes...</span>
            <ul v-else>
                <template v-for="[poste, notes] in notesByPoste" :key="poste">
                    <li v-if="notes.length > 1">
                        <div class="gap-1text-left flex px-2 font-semibold">
                            <div class="">{{ poste }}</div>
                            <div class="flex-1 text-right">
                                {{
                                    currencyFormatter.format(
                                        sumPoste(notes) / 100,
                                    )
                                }}
                            </div>
                        </div>
                    </li>
                    <template v-for="note in notes" :key="note.id">
                        <li
                            @click="openEditor(note.id)"
                            class="cursor-pointer hover:bg-primary-foreground"
                        >
                            <div class="flex gap-1 px-2 text-left">
                                <div
                                    v-if="!isOnlyOneMonthSelected"
                                    class="flex-1"
                                >
                                    {{
                                        (note.month + 1)
                                            .toFixed()
                                            .padStart(2, '0')
                                    }}/{{ note.year }}
                                </div>
                                <div v-if="notes.length == 1" class="flex-3">
                                    {{ note.poste }}
                                </div>
                                <div
                                    v-if="note.label"
                                    class="flex-4 ps-2 italic"
                                >
                                    {{ note.label }}
                                </div>
                                <div
                                    class="flex-1 text-right"
                                    :class="{ 'bg-green-100': note.credit }"
                                >
                                    {{
                                        currencyFormatter.format(
                                            note.price / 100,
                                        )
                                    }}
                                </div>
                            </div>
                        </li>
                    </template>
                </template>
                <template v-for="note in notesWitoutPoste" :key="note.id">
                    <li
                        @click="openEditor(note.id)"
                        class="cursor-pointer hover:bg-primary-foreground"
                    >
                        <div class="flex gap-1 px-2 text-left">
                            <div v-if="!isOnlyOneMonthSelected" class="flex-1">
                                {{
                                    (note.month + 1).toFixed().padStart(2, '0')
                                }}/{{ note.year }}
                            </div>
                            <div class="flex-4">{{ note.label }}</div>
                            <div
                                class="flex-1 text-right"
                                :class="{ 'bg-green-100': note.credit }"
                            >
                                {{ currencyFormatter.format(note.price / 100) }}
                            </div>
                        </div>
                    </li>
                </template>
            </ul>
        </CardContent>
        <CardFooter class="rounded-b-md border-t bg-muted">
            <div class="flex justify-between gap-1">
                <span>{{ result?.count || 0 }} notes</span>
                <span class="font-semibold">{{
                    currencyFormatter.format(total / 100)
                }}</span>
            </div>
        </CardFooter>
    </Card>
</template>

<script setup lang="ts">
import { PlusCircle } from '@lucide/vue';
import { count, eq, sum, useLiveQuery } from '@tanstack/vue-db';
import { computed } from 'vue';
import { useEditor } from '@/composables/useEditor';
import { useFilters } from '@/composables/useFilters';
import { useNotes } from '@/composables/useNotes';
import { currencyFormatter } from '@/lib/helpers';
import type { App } from '@/wayfinder/types';
import { Button } from '../ui/button';
import {
    Card,
    CardHeader,
    CardTitle,
    CardContent,
    CardFooter,
    CardAction,
} from '../ui/card';
const props = defineProps<{
    category: App.Models.Category;
}>();

const { openEditor } = useEditor();

const { notesFiltered } = useNotes();

const { collection: notesByCategory } = useLiveQuery(
    (q) =>
        q
            .from({ n: notesFiltered.value })
            .where(({ n }) => eq(n.category_id, props.category.id)),
    [notesFiltered, props.category.id],
);

const { data: notes, isLoading: isLoadingNotes } = useLiveQuery(
    (q) =>
        q
            .from({ n: notesByCategory.value })
            .orderBy(({ n }) => n.category)
            .orderBy(({ n }) => n.poste)
            .orderBy(({ n }) => n.label),
    [notesByCategory],
);

const notesByPoste = computed(() => {
    const withPostes = notes.value.filter((n) => n.poste_id);

    if (withPostes.length == 0) {
        return [];
    }

    return Map.groupBy(notes.value, (n) => n.poste);
});

const notesWitoutPoste = computed(() => {
    return notes.value.filter((n) => !n.poste_id);
});

const { data: result } = useLiveQuery(
    (q) =>
        q
            .from({ n: notesByCategory.value })
            .select(({ n }) => ({ total: sum(n.price), count: count(n.id) }))
            .findOne(),
    [notesByCategory],
);

const total = computed(() => result.value?.total || 0);

const { openCreateEditor } = useEditor();
const { startDate, isOnlyOneMonthSelected } = useFilters();

const onNewNote = () => {
    openCreateEditor({
        year: startDate.value?.year,
        month: (startDate.value?.month || 1) - 1,
        category_id: props.category.id,
    });
};

const sumPoste = (notes: { price: number }[]) => {
    return notes.reduce((sum, note) => sum + note.price, 0);
};
</script>
