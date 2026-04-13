<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    approval: {
        type: Object,
        required: true
    }
});

const form = useForm({
    status: '',
    comments: ''
});

const submit = (status) => {
    form.status = status;
    form.put(route('approvals.update', props.approval.id));
};
</script>

<template>
    <Head :title="`Review: ${approval.document.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Review Document</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="mb-6">
                            <Link
                                :href="route('approvals.index')"
                                class="text-blue-600 hover:text-blue-800 text-sm"
                            >
                                &larr; Back to Approvals
                            </Link>
                        </div>

                        <div class="mb-8">
                            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ approval.document.title }}</h1>
                            
                            <div class="flex items-center space-x-4 mb-6">
                                <span class="text-sm text-gray-500">
                                    Submitted by {{ approval.document.user.name }} on {{ new Date(approval.document.created_at).toLocaleDateString() }}
                                </span>
                                <span class="text-sm text-gray-500">Level {{ approval.level }} Approval</span>
                            </div>

                            <div class="prose max-w-none">
                                <p class="text-gray-700 whitespace-pre-wrap">{{ approval.document.content }}</p>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Approval Decision</h2>
                            
                            <form @submit.prevent="submit('approved')" class="mb-4">
                                <div class="mb-4">
                                    <label for="comments" class="block text-sm font-medium text-gray-700 mb-2">
                                        Comments (optional)
                                    </label>
                                    <textarea
                                        id="comments"
                                        v-model="form.comments"
                                        rows="4"
                                        class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                        placeholder="Add any comments about your decision..."
                                    ></textarea>
                                    <div v-if="form.errors.comments" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.comments }}
                                    </div>
                                </div>

                                <div class="flex space-x-4">
                                    <button
                                        type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded"
                                        :disabled="form.processing"
                                    >
                                        Approve Document
                                    </button>
                                    <button
                                        type="button"
                                        @click="submit('rejected')"
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded"
                                        :disabled="form.processing"
                                    >
                                        Reject Document
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div v-if="approval.document.approvals.length > 1" class="border-t pt-6 mt-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-4">Other Approvals</h2>
                            
                            <div class="space-y-3">
                                <div
                                    v-for="otherApproval in approval.document.approvals.filter(a => a.id !== approval.id)"
                                    :key="otherApproval.id"
                                    class="border rounded-lg p-4"
                                >
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <span class="font-medium">{{ otherApproval.approver.name }}</span>
                                            <span class="text-sm text-gray-500">Level {{ otherApproval.level }}</span>
                                        </div>
                                        <span
                                            :class="{
                                                'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full': true,
                                                'bg-yellow-100 text-yellow-800': otherApproval.status === 'pending',
                                                'bg-green-100 text-green-800': otherApproval.status === 'approved',
                                                'bg-red-100 text-red-800': otherApproval.status === 'rejected'
                                            }"
                                        >
                                            {{ otherApproval.status }}
                                        </span>
                                    </div>
                                    <div v-if="otherApproval.comments" class="text-sm text-gray-600 mt-2">
                                        {{ otherApproval.comments }}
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
