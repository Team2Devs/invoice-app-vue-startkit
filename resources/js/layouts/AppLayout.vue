<script setup lang="ts">
import "vue-sonner/style.css"
import { Toaster, toast } from 'vue-sonner';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import type { AppPageProps, BreadcrumbItemType } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { onMounted } from 'vue';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const page = usePage<AppPageProps>()

onMounted(async () => {
    if (page.props.flash.message) {
        toast.success(page.props.flash.message)
    }
    if (page.props.flash.error) {
        toast.error(page.props.flash.error)
    }
})

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Toaster rishColors position="top-center" />
        <slot />
    </AppLayout>
</template>
