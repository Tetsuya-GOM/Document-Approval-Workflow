<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    document: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <Head :title="document.title" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Document Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="mb-6">
                            <Link
                                href="/documents"
                                class="text-blue-600 hover:text-blue-800 text-sm"
                            >
                                &larr; Back to Documents
                            </Link>
                        </div>

                        <div class="mb-8">
                            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ document.title }}</h1>
                            
                            <div class="flex items-center space-x-4 mb-6">
                                <span
                                    :class="{
                                        'px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full': true,
                                        'bg-yellow-100 text-yellow-800': document.status === 'pending',
                                        'bg-green-100 text-green-800': document.status === 'approved',
                                        'bg-red-100 text-red-800': document.status === 'rejected'
                                    }"
                                >
                                    {{ document.status.toUpperCase() }}
                                </span>
                                <span class="text-sm text-gray-500">
                                    Created by {{ document.user.name }} on {{ new Date(document.created_at).toLocaleDateString() }}
                                </span>
                            </div>

                            <div class="prose max-w-none">
                                <p class="text-gray-700 whitespace-pre-wrap">{{ document.content }}</p>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Approval History</h2>
                            
                            <div v-if="document.approvals.length === 0" class="text-gray-500">
                                No approvals yet.
                            </div>
                            
                            <div v-else class="space-y-4">
                                <div
                                    v-for="approval in document.approvals"
                                    :key="approval.id"
                                    class="border rounded-lg p-4"
                                >
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center space-x-3">
                                            <span class="font-medium">{{ approval.approver.name }}</span>
                                            <span class="text-sm text-gray-500">Level {{ approval.level }}</span>
                                        </div>
                                        <span
                                            :class="{
                                                'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full': true,
                                                'bg-yellow-100 text-yellow-800': approval.status === 'pending',
                                                'bg-green-100 text-green-800': approval.status === 'approved',
                                                'bg-red-100 text-red-800': approval.status === 'rejected'
                                            }"
                                        >
                                            {{ approval.status }}
                                        </span>
                                    </div>
                                    <div v-if="approval.comments" class="text-sm text-gray-600 mt-2">
                                        {{ approval.comments }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-8">
                            <Link
                                :href="`/documents/${document.id}/edit`"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                            >
                                Edit Document
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
