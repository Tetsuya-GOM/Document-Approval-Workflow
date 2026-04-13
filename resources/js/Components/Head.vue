<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    title: String,
    metaDescription: String,
    metaKeywords: String
});
</script>

<template>
    <Head :title="title">
        <meta name="description" :content="metaDescription || 'Document Approval Workflow - Multi-level document approval process'">
        <meta name="keywords" :content="metaKeywords || 'document approval, workflow, Laravel, Vue, Inertia'">
        <meta property="og:title" :content="title">
        <meta property="og:description" :content="metaDescription || 'Document Approval Workflow - Multi-level document approval process'">
        <meta property="og:type" content="website">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" :content="title">
        <meta name="twitter:description" :content="metaDescription || 'Document Approval Workflow - Multi-level document approval process'">
    </Head>
</template>
