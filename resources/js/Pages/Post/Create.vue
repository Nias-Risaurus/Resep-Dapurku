<script setup>
import Layout from '../../Layouts/App.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
    title: '',
    category: '',
    image: '',
    image_file: null,
    description: '',
    ingredients: '',
    steps: '',
    cooking_time: '',
    difficulty: 'Mudah',
    servings: '',
})

const imagePreview = ref(null)

function handleFileChange(e) {
    const file = e.target.files[0]
    if (file) {
        form.image_file = file
        imagePreview.value = URL.createObjectURL(file)
    }
}

function storeRecipe() {
    form.post('/posts')
}
</script>

<template>
    <Layout>
        <Head title="Tambah Resep Baru" />

        <div class="form-page recipe-form-page">
            <Link href="/posts" class="back-link">&larr; Kembali ke koleksi resep</Link>

            <div class="form-heading">
                <div>
                    <p class="eyebrow">RESEP BARU / DRAFT</p>
                    <h1>Masak sesuatu<br><em>yang istimewa.</em></h1>
                </div>
                <p class="lede">Tuliskan resep andalan keluarga atau kreasi dapurmu agar bisa dinikmati banyak orang.</p>
            </div>

            <div class="form-card">
                <form @submit.prevent="storeRecipe">
                    <div class="field-grid">
                        <div class="field-group">
                            <label for="title">Nama Masakan <span class="text-red-500">*</span></label>
                            <input
                                id="title"
                                v-model="form.title"
                                type="text"
                                placeholder="Contoh: Rendang Daging Minang"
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
                                placeholder="Contoh: Sumatra, Jawa, Rumahan, Sarapan"
                                required
                            />
                            <div v-if="form.errors.category" class="field-error">{{ form.errors.category }}</div>
                        </div>
                    </div>

                    <!-- Image / Foto Masakan -->
                    <div class="field-grid">
                        <div class="field-group">
                            <label for="image_file">Unggah Foto Masakan (Opsional)</label>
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
                            <label for="image">Atau Tautan Gambar Online (URL)</label>
                            <input
                                id="image"
                                v-model="form.image"
                                type="url"
                                placeholder="https://images.unsplash.com/..."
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
                            placeholder="Ceritakan sedikit tentang cita rasa, aroma, atau momen yang pas untuk memasak hidangan ini..."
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
                                placeholder="45"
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
                                placeholder="4"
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
                                placeholder="500 gr daging sapi&#10;5 siung bawang putih cincang&#10;2 batang serai memarkan&#10;1 liter santan"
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
                                placeholder="1. Tumis bumbu halus hingga harum dan matang.&#10;2. Masukkan daging sapi, aduk hingga berubah warna.&#10;3. Tuang santan perlahan sambil diaduk rata."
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
                            {{ form.processing ? 'Menyimpan...' : 'Simpan resep' }} <span>&rarr;</span>
                        </button>
                        <button
                            type="reset"
                            class="button button--quiet"
                            @click="form.reset()"
                        >
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Layout>
</template>
