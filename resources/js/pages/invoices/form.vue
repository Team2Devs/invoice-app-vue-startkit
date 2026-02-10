<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import invoices from '@/routes/invoices/index.js';
import { store } from '@/routes/invoices';
import type { Customer, Invoice, Product, BreadcrumbItem } from '@/types';
import { Form, Head, useForm, usePage } from '@inertiajs/vue3';
import { Save, Trash } from 'lucide-vue-next';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import Label from '@/components/ui/label/Label.vue';
import Separator from '@/components/ui/separator/Separator.vue';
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
import Input from '@/components/ui/input/Input.vue';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';


const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Invoices',
        href: invoices.index().url,
    },
];

type Props = {
    invoice: Invoice,
    customers: Customer,
    products: Product
}

const props = defineProps<Props>()
let listProductItem = ref<Product[]>(
    props.invoice.invoice_items
)
const data = useForm({
    discount: props.invoice.discount
})

const { url } = usePage()

const handleAddProduct = (product: any) => {
    const newProductItem = {
        id: product.id,
        product_id: product.id,
        name: product.name,
        quantity: 1,
        price: 0
    }
    listProductItem.value.push(newProductItem)
}

const handleDeleteItem = (i: any) => {
    listProductItem.value.splice(i, 1)
}

const calculateSubTotal = () => {
    let total = 0
    listProductItem.value.map((data: any) => {
        total = total + (data.quantity * data.price)
    })
    return total
}

const action = props.invoice.id
    ? invoices.update.form({ invoice: props.invoice.id })
    : invoices.store.form()


</script>

<template>

    <Head title="Invoices" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-2 items-center rounded-xl p-6">
            <Form v-bind="action" v-slot="{ errors, processing }" :transform="data => ({
                ...data,
                invoice_items: JSON.stringify(listProductItem),
                sub_total: calculateSubTotal(),
            })">
                <div class="mt-[-70px] mb-[29px] flex justify-between gap-4 md:w-[800px]">
                    <h1 class="text-2xl">
                        {{ url != "/invoices/create" ? 'Edit Invoice' : 'Create Invoice' }}
                    </h1>
                    <Button>
                        <Save /> {{ processing ? 'Saving ...' : 'Save Invoice' }}
                    </Button>
                </div>
                <div class="flex justify-between gap-4 pb-10 md:w-[800px]">
                    <div class="md:w-[250px]">
                        <span>Customer</span>
                        <Select id="customer_id" name="customer_id" v-model="invoice.customer_id">
                            <SelectTrigger>
                                <SelectValue placeholder="Select a Customer" />
                            </SelectTrigger>
                            <SelectContent class="md:w-[250px]">
                                <SelectItem :value="customer.id" v-for="customer in customers" :key="customer.id">
                                    {{ customer.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="errors.customer_id" />
                    </div>
                    <div>
                        <div class="grid w-full gap-2 py-1">
                            <Label htmlFor="date">Date</Label>
                            <Input id="date" type="date" name="date" :defaultValue="invoice.date" />
                        </div>
                        <div class="grid w-full gap-2 py-1">
                            <Label htmlFor="due_date">Date</Label>
                            <Input id="due_date" type="date" name="due_date" :defaultValue="invoice.due_date" />
                            <InputError :message="errors.due_date" />
                        </div>
                    </div>
                    <div>
                        <div class="grid w-full gap-2 py-1">
                            <Label htmlFor="number">Number</Label>
                            <Input id="number" type="text" name="number" :defaultValue="invoice.number" />
                        </div>
                        <div class="grid w-full gap-2 py-1">
                            <Label htmlFor="reference">Reference</Label>
                            <Input id="reference" type="text" name="reference" :defaultValue="invoice.reference" />
                            <InputError :message="errors.reference" />
                        </div>
                    </div>
                </div>
                <div class="w-[800px]">
                    <Separator />
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-100">Product</TableHead>
                                <TableHead class="w-25">Unit Price</TableHead>
                                <TableHead class="w-25">Quantity</TableHead>
                                <TableHead>Total</TableHead>
                                <TableHead class="text-end"></TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="(item, i) in listProductItem" :key="item.id">
                                <TableCell class="w-100">{{ item.product ? item.product.name : item.name }}</TableCell>
                                <TableCell><Input class="w-25" type="text" v-model="item.price"
                                        :defaultValue="item.price" /></TableCell>
                                <TableCell><Input class="w-20 text-center" type="text" v-model="item.quantity"
                                        :defaultValue="item.quantity" /></TableCell>
                                <TableCell>$ {{ (item.price) * (item.quantity) }}</TableCell>
                                <TableCell class="flex items-center justify-end">
                                    <Button variant="outline" @click="handleDeleteItem(i)">
                                        <Trash />
                                    </Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
                <div class="w-[800px] pt-4">
                    <Select class="md:w-[250px]">
                        <SelectTrigger class="md:w-[250px]">
                            <p>Add Line Item</p>
                        </SelectTrigger>
                        <SelectContent class="md:w-[250px]">
                            <SelectItem :value="product.id" v-for="product in products" :key="product.id"
                                @click="handleAddProduct(product)">
                                {{ product.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div class="grid gap-4 pt-14 md:w-[800px]">
                    <div class="flex gap-4">
                        <div class="grid w-full gap-4">
                            <Label for="note">Term and conditions</Label>
                            <Textarea id="note" name="note" :defaultValue="invoice.note" />
                            <InputError :message="errors.note" />
                        </div>
                        <div class="grid w-full gap-4">
                            <div class="flex justify-end gap-4">
                                <span>Sub Total</span>
                                <span class="w-25 text-end">$ {{ calculateSubTotal() }}</span>
                            </div>
                            <div class="flex justify-end gap-4">
                                <span>Discount</span>
                                <Input id="discount" type="text" class="w-25 text-end" name="discount"
                                    v-model="data.discount" />
                                <InputError :message="errors.discount" />
                            </div>
                            <div class="flex justify-end gap-4">
                                <span>Total</span>
                                <span class="w-25 text-end">$ {{ calculateSubTotal() - data.discount }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between md:w-[800px] pt-10">
                    <div></div>
                    <div class="flex gap-2">
                        <Button variant="secondary">Cancel</Button>
                        <Button>
                            <Save />{{ processing ? 'Saving ...' : 'Save Invoice' }}
                        </Button>
                    </div>
                </div>
            </Form>
        </div>
    </AppLayout>
</template>
