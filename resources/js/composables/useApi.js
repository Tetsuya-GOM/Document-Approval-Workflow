import { ref } from 'vue';
import api from '@/services/api';

export function useApi() {
    const loading = ref(false);
    const error = ref(null);

    const getDocuments = async () => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.get('/documents');
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to fetch documents';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const createDocument = async (documentData) => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.post('/documents', documentData);
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to create document';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const updateDocument = async (id, documentData) => {
        loading.value = true;
        error.value = null;
        try {
            const response = await api.put(`/documents/${id}`, documentData);
            return response.data;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to update document';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const deleteDocument = async (id) => {
        loading.value = true;
        error.value = null;
        try {
            await api.delete(`/documents/${id}`);
            return true;
        } catch (err) {
            error.value = err.response?.data?.message || 'Failed to delete document';
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        loading,
        error,
        getDocuments,
        createDocument,
        updateDocument,
        deleteDocument,
    };
}
