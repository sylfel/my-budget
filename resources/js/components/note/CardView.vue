<template>
    <span v-if="isLoading"></span>
    <template v-else>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
            <template v-for="category in categories" :key="category.id">
                <CardCategory :category="category" />
            </template>
        </div>
    </template>
</template>

<script setup lang="ts">
import { useLiveQuery } from '@tanstack/vue-db';
import { useCollections } from '@/composables/useCollections';
import CardCategory from './CardCategory.vue';

const { categoriesCollection } = useCollections();

const { data: categories, isLoading } = useLiveQuery((q) =>
    q
        .from({ categories: categoriesCollection })
        .orderBy(({ categories }) => categories.label),
);
</script>
