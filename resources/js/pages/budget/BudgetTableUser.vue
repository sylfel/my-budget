<template>
    <Table class="ps-4">
        <TableHeader>
            <TableRow>
                <TableHead>Name</TableHead>
                <TableHead>Email</TableHead>
                <TableHead>Role</TableHead>
                <TableHead>
                    <Button>
                        <PlusCircle />
                    </Button>
                </TableHead>
            </TableRow>
        </TableHeader>
        <TableBody>
            <TableRow v-for="user in users" :key="user.id">
                <TableCell>{{ user.name }}</TableCell>
                <TableCell>{{ user.email }}</TableCell>
                <TableCell>
                    <Select
                        :model-value="user.pivot.role"
                        @update:model-value="
                            ($role) => onUpdateRole(user, $role)
                        "
                    >
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="Select a role" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="role in roles"
                                :key="role"
                                :value="role"
                            >
                                {{ role }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </TableCell>
                <TableCell>
                    <Button
                        :disabled="user.pivot.role === 'toto'"
                        @click="onRemoveUser(user)"
                    >
                        <Trash />
                    </Button>
                </TableCell>
            </TableRow>
        </TableBody>
    </Table>
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { PlusCircle, Trash } from '@lucide/vue';
import type { AcceptableValue } from 'reka-ui';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    update as updateUser,
    remove as removeUser,
} from '@/wayfinder/routes/budget-user';
import type { App } from '@/wayfinder/types';

const { budget } = defineProps<{
    budget: App.Models.Budget;
    users: UserWithPivot[];
    roles: App.Enums.Role[];
}>();

type UserWithPivot = App.Models.User & { pivot: App.Models.BudgetUser };

const onUpdateRole = (user: UserWithPivot, role: AcceptableValue) => {
    if (!role) {
        return;
    }

    router.patch(
        updateUser({ budget: budget.id, user: user.id }),
        {
            role,
        },
        {
            onError: (errors) => {
                toast.error(errors.role);
            },
            onSuccess: () => {
                user.pivot.role = role?.toString();
            },
        },
    );
};

const onRemoveUser = (user: UserWithPivot) => {
    router.delete(removeUser({ budget: budget.id, user: user.id }), {
        onError: (errors) => {
            toast.error(errors.role);
        },
    });
};
</script>
