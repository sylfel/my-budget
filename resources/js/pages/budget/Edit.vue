<template>
    <Head title="Budget - configuration" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <header>
            <Link :href="show(budget.id)">
                <Button>
                    <ArrowLeft />
                </Button>
            </Link>
        </header>

        <main class="grid w-full grid-cols-2">
            <FieldSet class="max-w-lg">
                <FieldGroup>
                    <Form :action="updateBudget(budget.id)">
                        <Field class="mb-4 ps-4">
                            <FieldLabel for="name"> Name </FieldLabel>
                            <FieldDescription>
                                Choose a unique name for your budget.
                            </FieldDescription>
                            <Input
                                name="name"
                                type="text"
                                placeholder="Budget name"
                                :default-value="budget.name ?? undefined"
                            />
                        </Field>
                        <Field class="mb-4 ps-4">
                            <FieldLabel for="description">
                                Description
                            </FieldLabel>
                            <FieldDescription>
                                Provide a brief description of your budget.
                            </FieldDescription>
                            <Input
                                name="description"
                                type="text"
                                placeholder="Budget description"
                                :default-value="budget.description ?? undefined"
                            />
                        </Field>
                        <div class="flex justify-end py-2">
                            <Button type="submit">Save</Button>
                        </div>
                    </Form>
                </FieldGroup>
            </FieldSet>

            <BudgetTableUser :budget="budget" :users="users" :roles="roles" />
        </main>
    </div>
</template>

<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
    FieldSet,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { show } from '@/wayfinder/App/Http/Controllers/BudgetController';
import { home } from '@/wayfinder/routes';
import { update as updateBudget } from '@/wayfinder/routes/budget';
import type { App } from '@/wayfinder/types';
import BudgetTableUser from './BudgetTableUser.vue';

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

type UserWithPivot = App.Models.User & { pivot: App.Models.BudgetUser };

const { budget } = defineProps<{
    budget: App.Models.Budget;
    users: UserWithPivot[];
    categories: App.Models.Category[];
    roles: App.Enums.Role[];
}>();
</script>
