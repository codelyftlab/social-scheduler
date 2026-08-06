<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    content: '',
    media: null,
    scheduled_at: '',
});

function handleFileChange(e) {
    form.media = e.target.files[0];
}

function submit() {
    form.post(route('posts.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-2xl mx-auto p-6">
            <h1 class="text-xl font-semibold mb-4">Create Post</h1>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Caption</label>
                    <textarea
                        v-model="form.content"
                        rows="4"
                        maxlength="2200"
                        class="w-full border rounded p-2"
                    ></textarea>
                    <p v-if="form.errors.content" class="text-red-600 text-sm">{{ form.errors.content }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Image</label>
                    <input type="file" accept="image/*" @change="handleFileChange" />
                    <p v-if="form.errors.media" class="text-red-600 text-sm">{{ form.errors.media }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Schedule for</label>
                    <input
                        type="datetime-local"
                        v-model="form.scheduled_at"
                        class="border rounded p-2"
                    />
                    <p v-if="form.errors.scheduled_at" class="text-red-600 text-sm">{{ form.errors.scheduled_at }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50"
                >
                    Schedule Post
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>