<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { getLocalTimeZone, today } from '@internationalized/date';
import { Grid, PlusCircle, Rows3, Settings } from '@lucide/vue';
import type { Ref } from 'vue';
import { onMounted, provide, ref } from 'vue';
import Editor from '@/components/editor/Editor.vue';
import MonthsSelector from '@/components/filter/MonthsSelector.vue';
import CardView from '@/components/note/CardView.vue';
import TableView from '@/components/note/TableView.vue';
import Button from '@/components/ui/button/Button.vue';
import SidebarProvider from '@/components/ui/sidebar/SidebarProvider.vue';
import { Toggle } from '@/components/ui/toggle';
import { useEditor } from '@/composables/useEditor';
import { useFilters } from '@/composables/useFilters';
import { home } from '@/wayfinder/routes';
import { edit } from '@/wayfinder/routes/budget';
import type { App } from '@/wayfinder/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Budget',
                href: home(),
            },
        ],
    },
});

const { budget } = defineProps<{
    budget: App.Models.Budget;
}>();

provide('BUDGET_ID', budget.id);

const { startDate, endDate } = useFilters();

onMounted(() => {
    // TODO : use URL Params ?
    startDate.value = today(getLocalTimeZone()).set({ day: 1, month: 1 });
    endDate.value = startDate.value.add({ years: 1 });
});

const { openCreateEditor } = useEditor();

const onNewNote = () => {
    openCreateEditor({
        year: startDate.value?.year,
        month: (startDate.value?.month || 1) - 1,
    });
};

const currentView: Ref<'grid' | 'table'> = ref('grid');
</script>

<template>
    <Head title="Budget" />
    <SidebarProvider>
        <main class="w-full">
            <div
                class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
            >
                <div class="flex items-center gap-4">
                    <div>
                        <h3 class="text-sm">{{ budget.name }}</h3>
                        <p class="text-xs text-muted-foreground">
                            {{ budget.description }}
                        </p>
                    </div>
                    <MonthsSelector />
                    <div class="flex-1" />
                    <div>
                        <Toggle
                            variant="outline"
                            :model-value="currentView === 'grid'"
                            @update:model-value="currentView = 'grid'"
                            class="data-[state=on]:bg-primary data-[state=on]:text-primary-foreground"
                        >
                            <Grid />
                        </Toggle>
                        <Toggle
                            variant="outline"
                            :model-value="currentView === 'table'"
                            @update:model-value="currentView = 'table'"
                            class="data-[state=on]:bg-primary data-[state=on]:text-primary-foreground"
                        >
                            <Rows3 />
                        </Toggle>
                    </div>

                    <Button @click="onNewNote()">
                        New note
                        <PlusCircle />
                    </Button>

                    <Link :href="edit(budget.id)">
                        <Button>
                            <Settings />
                        </Button>
                    </Link>
                </div>
                <TableView v-if="currentView === 'table'" />
                <CardView v-else-if="currentView === 'grid'" />
            </div>
        </main>
        <Editor />
    </SidebarProvider>
</template>
