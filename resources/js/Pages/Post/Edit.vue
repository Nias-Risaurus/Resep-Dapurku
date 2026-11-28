<script setup>
import Layout from '../../Layouts/App.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
    post: Object,
})

const form = useForm({
    title: props.post.title || '',
    category: props.post.category || '',
    image: props.post.image || '',
    image_file: null,
    description: props.post.description || props.post.content || '',
    ingredients: props.post.ingredients || '',
    steps: props.post.steps || '',
    cooking_time: props.post.cooking_time || '',
    difficulty: props.post.difficulty || 'Mudah',
    servings: props.post.servings || '',
})

const imagePreview = ref(props.post.image || null)

function handleFileChange(e) {
    const file = e.target.files[0]
    if (file) {
        form.image_file = file
        imagePreview.value = URL.createObjectURL(file)
    }
}

function updateRecipe() {
    if (form.image_file) {
        form.transform(data => ({
            ...data,
            _method: 'put',
        })).post(`/posts/${props.post.id}`)
    } else {
        form.put(`/posts/${props.post.id}`)
    }
}
</script>

<template>
    <Layout>
        <Head title="Edit Resep" />

        <div class="form-page recipe-form-page">
            <Link href="/posts" class="back-link">&larr; Kembali ke koleksi resep</Link>

            <div class="form-heading">
                <div>
                    <p class="eyebrow">EDIT RESEP / #{{ String(props.post.id).padStart(2, '0') }}</p>
                    <h1>Perbaiki rasa,<br><em>sesuai selera.</em></h1>
                </div>
                <p class="lede">Perbarui takaran bahan atau langkah memasak agar resep andalanmu semakin sempurna.</p>
            </div>

            <div class="form-card">
                <form @submit.prevent="updateRecipe">
                    <div class="field-grid">
                        <div class="field-group">
                            <label for="title">Nama Masakan <span class="text-red-500">*</span></label>
                            <input
                                id="title"
                                v-model="form.title"
                                type="text"
                                required
                            />
                            <div v-if="form.errors.title" class="field-error">{{ form.errors.title }}</div>
                        </div>

                        <div class="field-group">
                            <label for="category">Kategori Daerah / Sajian <span class="text-red-500">*</span></label>
                            <input
                                id="category"
                                v-model="form.category"
                                type="text"
                                required
                            />
                            <div v-if="form.errors.category" class="field-error">{{ form.errors.category }}</div>
                        </div>
                    </div>

                    <!-- Image / Foto Masakan -->
                    <div class="field-grid">
                        <div class="field-group">
                            <label for="image_file">Ganti Foto Masakan (Unggah File)</label>
                            <input
                                id="image_file"
                                type="file"
                                accept="image/*"
                                @change="handleFileChange"
                                class="file-input"
                            />
                            <div v-if="form.errors.image_file" class="field-error">{{ form.errors.image_file }}</div>
                        </div>

                        <div class="field-group">
                            <label for="image">Atau Perbarui URL Foto</label>
                            <input
                                id="image"
                                v-model="form.image"
                                type="url"
                                placeholder="https://..."
                            />
                            <div v-if="form.errors.image" class="field-error">{{ form.errors.image }}</div>
                        </div>
                    </div>

                    <div v-if="imagePreview || form.image" class="mb-5">
                        <p class="text-xs text-stone-500 mb-1 font-semibold">Pratinjau Foto:</p>
                        <div class="w-32 h-24 rounded-lg overflow-hidden border border-stone-300">
                            <img :src="imagePreview || form.image" alt="Preview" class="w-full h-full object-cover" />
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="description">Cerita Singkat / Deskripsi <span class="text-red-500">*</span></label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            required
                        ></textarea>
                        <div v-if="form.errors.description" class="field-error">{{ form.errors.description }}</div>
                    </div>

                    <div class="field-grid field-grid--three">
                        <div class="field-group">
                            <label for="cooking_time">Waktu Masak (menit) <span class="text-red-500">*</span></label>
                            <input
                                id="cooking_time"
                                v-model="form.cooking_time"
                                type="number"
                                min="1"
                                required
                            />
                            <div v-if="form.errors.cooking_time" class="field-error">{{ form.errors.cooking_time }}</div>
                        </div>

                        <div class="field-group">
                            <label for="difficulty">Tingkat Kesulitan <span class="text-red-500">*</span></label>
                            <select id="difficulty" v-model="form.difficulty" required>
                                <option value="Mudah">Mudah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Sulit">Sulit</option>
                            </select>
                            <div v-if="form.errors.difficulty" class="field-error">{{ form.errors.difficulty }}</div>
                        </div>

                        <div class="field-group">
                            <label for="servings">Porsi Saji (orang) <span class="text-red-500">*</span></label>
                            <input
                                id="servings"
                                v-model="form.servings"
                                type="number"
                                min="1"
                                required
                            />
                            <div v-if="form.errors.servings" class="field-error">{{ form.errors.servings }}</div>
                        </div>
                    </div>

                    <div class="field-grid">
                        <div class="field-group">
                            <label for="ingredients">Daftar Bahan (1 bahan per baris) <span class="text-red-500">*</span></label>
                            <textarea
                                id="ingredients"
                                v-model="form.ingredients"
                                rows="8"
                                required
                            ></textarea>
                            <div v-if="form.errors.ingredients" class="field-error">{{ form.errors.ingredients }}</div>
                        </div>

                        <div class="field-group">
                            <label for="steps">Langkah Memasak (1 langkah per baris) <span class="text-red-500">*</span></label>
                            <textarea
                                id="steps"
                                v-model="form.steps"
                                rows="8"
                                required
                            ></textarea>
                            <div v-if="form.errors.steps" class="field-error">{{ form.errors.steps }}</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button
                            type="submit"
                            class="button button--primary"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan perubahan' }} <span>&rarr;</span>
                        </button>
                        <Link :href="`/posts/${post.id}`" class="button button--quiet">
                            Batal
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </Layout>
</template>
