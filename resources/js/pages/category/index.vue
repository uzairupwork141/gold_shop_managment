
<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

import AppLayout from '../../components/AppLayout.vue';
import PageHeader from '../../components/PageHeader.vue';
import BaseButton from '../../components/BaseButton.vue';
import BaseModal from '../../components/BaseModal.vue';
import BaseInput from '../../components/BaseInput.vue';

type Category = {
    id: number;
    name: string;
    description: string | null;
    image: string | null;
};

const props = defineProps<{
    categories: {
        data: Category[];
    };
}>();

const showModal = ref(false);
const editingCategory = ref<Category | null>(null);
const search = ref('');

const form = useForm({
    name: '',
    description: '',
});

const categoryList = computed(() => props.categories.data ?? []);

const filteredCategories = computed(() => {
    return categoryList.value.filter(category =>
        category.name.toLowerCase().includes(search.value.toLowerCase())
    );
});

const openCreateModal = () => {
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
    showModal.value = true;
};

const openEditModal = (category: Category) => {
    editingCategory.value = category;

    form.name = category.name;
    form.description = category.description ?? '';

    form.clearErrors();
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    form.clearErrors();
    editingCategory.value = null;
};

const submit = () => {
    if (editingCategory.value) {
        form.put(`/categories/${editingCategory.value.id}`, {
            onSuccess: closeModal,
        });
    } else {
        form.post('/categories', {
            onSuccess: closeModal,
        });
    }
};

const deleteCategory = (category: Category) => {
    if (confirm(`Are you sure you want to delete ${category.name}?`)) {
        router.delete(`/categories/${category.id}`);
    }
};
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Categories"
            subtitle="Manage your product categories"
        />

        <div class="card border-0 shadow-sm">

            <!-- Header -->
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3">

                    <h5 class="mb-0">All Categories</h5>

                    <div class="d-flex gap-2">

                        <input
                            v-model="search"
                            type="text"
                            class="form-control"
                            placeholder="Search categories..."
                        />

                        <BaseButton @click="openCreateModal">
                            Add Category
                        </BaseButton>

                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr
                                v-for="(category, index) in filteredCategories"
                                :key="category.id"
                            >
                                <td>{{ index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ category.name }}
                                </td>

                                <td>
                                    {{ category.description ?? '-' }}
                                </td>

                                <td class="text-end">

                                    <button
                                        class="btn btn-sm btn-outline-primary me-2"
                                        @click="openEditModal(category)"
                                    >
                                        Edit
                                    </button>

                                    <button
                                        class="btn btn-sm btn-outline-danger"
                                        @click="deleteCategory(category)"
                                    >
                                        Delete
                                    </button>

                                </td>
                            </tr>

                            <tr v-if="filteredCategories.length === 0">
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No categories found.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

        <!-- Create / Edit Modal -->
        <BaseModal
            :show="showModal"
            :title="editingCategory ? 'Edit Category' : 'Add Category'"
            @close="closeModal"
        >
            <form @submit.prevent="submit">

                <div class="mb-3">
                    <label class="form-label">Category Name</label>

                    <BaseInput
                        v-model="form.name"
                        placeholder="Enter category name"
                    />

                    <div v-if="form.errors.name" class="text-danger small mt-1">
                        {{ form.errors.name }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea
                        v-model="form.description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter description"
                    ></textarea>

                    <div v-if="form.errors.description" class="text-danger small mt-1">
                        {{ form.errors.description }}
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <button
                        type="button"
                        class="btn btn-light"
                        @click="closeModal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Category' }}
                    </button>

                </div>

            </form>
        </BaseModal>

    </AppLayout>
</template>
