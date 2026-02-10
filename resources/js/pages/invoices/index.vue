<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import type { Invoice, BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import invoices from '@/routes/invoices/index.js';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableFooter,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import { Pencil, Plus, Trash } from 'lucide-vue-next';
import Button from '@/components/ui/button/Button.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Invoices',
        href: invoices.index().url,
    },
];

type Props = {
    collection: Invoice
}

const props = defineProps<Props>()

console.log('collection', props.collection)
</script>

<template>

    <Head title="Invoices" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="absolute top-1.5 flex items-center justify-end gap-2 right-4">
                <Button>
                    <Link :href="invoices.create()" class="flex gap-1">
                        <Plus />Add Invoice
                    </Link>
                </Button>
            </div>
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Number</TableHead>
                        <TableHead>Customer</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead>Due Date</TableHead>
                        <TableHead>Total</TableHead>
                        <TableHead>Created By</TableHead>
                        <TableHead class="text-end">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="item in props.collection.data" :key="item.id">
                        <TableCell>{{ item.number }}</TableCell>
                        <TableCell>{{ item.customer ? item.customer.name : '-' }}</TableCell>
                        <TableCell>{{ new Date(item.date).toLocaleDateString() }}</TableCell>
                        <TableCell>{{ new Date(item.due_date).toLocaleDateString() }}</TableCell>
                        <TableCell>$ {{ item.sub_total ? item.sub_total - item.discount : '-' }}</TableCell>
                        <TableCell>{{ item.user ? item.user.name : '-' }}</TableCell>
                        <TableCell class="text-end">
                            <Button variant="outline" class="mr-2" title="Edit">
                                <Link :href="invoices.edit(item.id)">
                                    <Pencil />
                                </Link>
                            </Button>
                            <Button variant="outline" title="Delete">
                                <Link :href="invoices.destroy(item.id)"
                                    onclick="return confirm('Are you sure you want to delete this invoice ?')">
                                    <Trash />
                                </Link>
                            </Button>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </AppLayout>
</template>
