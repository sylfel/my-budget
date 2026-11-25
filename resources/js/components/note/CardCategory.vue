<template>
    <Card class="gap-0 py-0 rounded-md shadow-md">
        <CardHeader class="bg-primary py-1 rounded-t-md">
            <CardTitle class="text-md">
                {{ props.category.label }}
            </CardTitle>
            <CardAction>
                <Button variant="ghost" @click="onNewNote">
                    <PlusCircle />
                </Button>
            </CardAction>
        </CardHeader>
        <CardContent class="flex-1 pt-1">
            <span v-if="isLoadingNotes">Loading notes...</span>
            <ul v-else>
                <li v-for="note in notes" :key="note.id" @click="openEditor(note.id)">
                    <div class="flex gap-1 text-left">
                        <div v-if="!isOnlyOneMonthSelected" class="flex-1">
                            {{ (note.month + 1).toFixed().padStart(2, '0') }}/{{ note.year }}
                        </div>
                        <div v-if="note.poste" class="flex-3">{{ note.poste }}</div>
                        <div class="flex-4">{{ note.label }}</div>
                        <!-- <div class="flex-1">{{ note.user_name }}</div> -->
                        <div class="flex-1 text-right" :class="{ 'bg-green-100': note.credit }">
                            {{ currencyFormatter.format(note.price / 100) }}
                        </div>
                    </div>
                </li>
            </ul>
        </CardContent>
        <!-- <CardFooter>
        </CardFooter> -->
    </Card>
</template>

<script setup lang="ts">
import type { App } from '@/wayfinder/types';
import { Card, CardHeader, CardTitle, CardContent, CardFooter, CardAction } from '../ui/card';
import { useNotes } from '@/composables/useNotes';
import { eq, useLiveQuery } from '@tanstack/vue-db';
import { currencyFormatter } from '@/lib/helpers';
import { useEditor } from '@/composables/useEditor';
import { PlusCircle } from '@lucide/vue';
import { Button } from '../ui/button';
import { useFilters } from '@/composables/useFilters';
const props = defineProps<{
    category: App.Models.Category;
}>();

const { openEditor } = useEditor();

const { notesFiltered } = useNotes();

const { data: notes, isLoading: isLoadingNotes } = useLiveQuery(
    (q) =>
        q
            .from({ n: notesFiltered.value })
            .where(({ n }) => eq(n.category_id, props.category.id))
            .orderBy(({ n }) => n.category)
            .orderBy(({ n }) => n.poste)
            .orderBy(({ n }) => n.label),
    [notesFiltered],
);

const { openCreateEditor } = useEditor();
const { startDate, isOnlyOneMonthSelected } = useFilters();

const onNewNote = () => {
    openCreateEditor({
        year: startDate.value?.year,
        month: (startDate.value?.month || 1) - 1,
        category_id: props.category.id,
    });
};

</script>
