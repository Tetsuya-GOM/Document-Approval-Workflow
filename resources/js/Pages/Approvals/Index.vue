<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AppHead from '@/Components/Head.vue';

defineProps({
    approvals: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <AppHead 
        title="Pending Approvals" 
        metaDescription="Review and approve documents awaiting your approval"
        metaKeywords="approvals, pending, review, document approval"
    />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pending Approvals</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Documents Pending Your Approval</h1>

                        <div v-if="approvals.length === 0" class="text-gray-500 text-center py-8">
                            No documents pending your approval.
                        </div>

                        <div v-else class="space-y-4">
                            <div
                                v-for="approval in approvals"
                                :key="approval.id"
                                class="border rounded-lg p-6 hover:shadow-md transition-shadow"
                            >
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ approval.document.title }}
                                        </h3>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Submitted by {{ approval.document.user.name }} on {{ new Date(approval.document.created_at).toLocaleDateString() }}
                                        </p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-500">Level {{ approval.level }}</span>
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <p class="text-gray-700 line-clamp-3">{{ approval.document.content }}</p>
                                </div>

                                <div class="flex items-center justify-between">
                                    <Link
                                        :href="`/documents/${approval.document.id}`"
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                    >
                                        View Full Document
                                    </Link>
                                    <div class="flex space-x-2">
                                        <Link
                                            :href="`/approvals/${approval.id}`"
                                            method="patch"
                                            :data="{ status: 'approved' }"
                                            as="button"
                                            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm"
                                        >
                                            Approve
                                        </Link>
                                        <Link
                                            :href="`/approvals/${approval.id}`"
                                            method="patch"
                                            :data="{ status: 'rejected' }"
                                            as="button"
                                            class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm"
                                        >
                                            Reject
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
