<script setup>
/**
 * =============================================================================
 * Halaman Detail Resep (Post/Show.vue) - Dapur Kita
 * =============================================================================
 * Menyajikan pendamping memasak interaktif (interactive cooking companion):
 * 1. Servings Scaler: kalkulasi otomatis takaran bahan saat jumlah porsi diubah.
 * 2. Interactive Checklist: coret bahan dan centang langkah masak yang sudah selesai.
 * 3. Cooking Timer: timer countdown otomatis berbasis estimasi waktu masak resep.
 * 4. Resep Terkait: rekomendasi resep dalam kategori sajian yang serupa.
 */
import RecipeCard from '@/Components/RecipeCard.vue'
import Layout from '../../Layouts/App.vue'
import { Head, Link } from '@inertiajs/vue3'
import { ref, computed, onUnmounted } from 'vue'

// -----------------------------------------------------------------------------
// PROPS (Data yang diterima dari PostController@show via Inertia)
// -----------------------------------------------------------------------------
const props = defineProps({
    post: Object,        // Objek data resep lengkap
    can_edit: Boolean,   // Hak akses apakah user berhak mengedit/menghapus resep ini
    related: Array,      // Rekomendasi resep terkait dalam kategori yang sama
})

// Porsi dasar dari data resep dan porsi reaktif yang bisa disesuaikan pengguna
const baseServings = computed(() => Number(props.post.servings) || 4)
const currentServings = ref(baseServings.value)

// Memisahkan teks bahan per baris
const ingredients = computed(() => {
    return props.post.ingredients?.split('\n').filter(Boolean) || []
})

// Memisahkan teks instruksi langkah memasak per baris
const steps = computed(() => {
    return props.post.steps?.split('\n').filter(Boolean) || []
})

// =============================================================================
// CHECKLIST BAHAN & LANGKAH MEMASAK INTERAKTIF
// =============================================================================
const checkedIngredients = ref(new Set())
function toggleIngredient(index) {
    if (checkedIngredients.value.has(index)) {
        checkedIngredients.value.delete(index)
    } else {
        checkedIngredients.value.add(index)
    }
}

// Interactive Cooking Steps
const completedSteps = ref(new Set())
function toggleStep(index) {
    if (completedSteps.value.has(index)) {
        completedSteps.value.delete(index)
    } else {
        completedSteps.value.add(index)
    }
}

// =============================================================================
// PENYESUAI TAKARAN BAHAN BERDASARKAN JUMLAH PORSI (SERVINGS SCALER)
// =============================================================================
function adjustServings(delta) {
    const next = currentServings.value + delta
    if (next >= 1 && next <= 50) {
        currentServings.value = next
    }
}

/**
 * Menghitung ulang angka takaran pada bahan makanan secara proporsional.
 * Contoh: "2 sendok makan kecap" untuk 4 porsi, jika dinaikkan ke 6 porsi
 * maka angka "2" otomatis diskalakan menjadi "3".
 */
function scaleIngredient(line) {
    if (!line) return ''
    const ratio = currentServings.value / baseServings.value
    if (ratio === 1) return line

    return line.replace(/^(\d+(?:[.,]\d+)?|\d+\/\d+)/, (match) => {
        let val
        if (match.includes('/')) {
            const [num, den] = match.split('/')
            val = parseFloat(num) / parseFloat(den)
        } else {
            val = parseFloat(match.replace(',', '.'))
        }
        const scaled = val * ratio
        return scaled % 1 === 0 ? scaled : Math.round(scaled * 10) / 10
    })
}

// =============================================================================
// TIMER HITUNG MUNDUR MEMASAK (COOKING TIMER)
// =============================================================================
const initialSeconds = computed(() => (Number(props.post.cooking_time) || 30) * 60)
const timerSeconds = ref(initialSeconds.value)
const isTimerRunning = ref(false)
const timerInterval = ref(null)
const timerFinished = ref(false)

const formattedTime = computed(() => {
    const m = Math.floor(timerSeconds.value / 60)
    const s = timerSeconds.value % 60
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`
})

function startTimer() {
    if (isTimerRunning.value) return
    isTimerRunning.value = true
    timerFinished.value = false

    timerInterval.value = setInterval(() => {
        if (timerSeconds.value > 0) {
            timerSeconds.value--
        } else {
            stopTimer()
            timerFinished.value = true
        }
    }, 1000)
}

function pauseTimer() {
    isTimerRunning.value = false
    if (timerInterval.value) {
        clearInterval(timerInterval.value)
    }
}

function resetTimer() {
    pauseTimer()
    timerSeconds.value = initialSeconds.value
    timerFinished.value = false
}

function stopTimer() {
    pauseTimer()
}

onUnmounted(() => {
    if (timerInterval.value) {
        clearInterval(timerInterval.value)
    }
})

// Share & Print
const copiedToast = ref(false)
function copyRecipeLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        copiedToast.value = true
        setTimeout(() => {
            copiedToast.value = false
        }, 2200)
    })
}

function printRecipe() {
    window.print()
}
</script>

<template>
    <Layout>
        <Head :title="`${post.title} — Resep Dapur Kita`" />

        <div class="recipe-detail">
            <div class="topbar-actions-row flex items-center justify-between mb-6">
                <Link href="/posts" class="back-link">
                    &larr; Kembali ke koleksi resep
                </Link>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        class="button button--quiet"
                        @click="copyRecipeLink"
                        title="Salin tautan resep"
                    >
                        <span>{{ copiedToast ? '✓ Tautan Disalin!' : '🔗 Bagikan' }}</span>
                    </button>

                    <button
                        type="button"
                        class="button button--quiet"
                        @click="printRecipe"
                        title="Cetak resep untuk memasak"
                    >
                        🖨 Cetak
                    </button>

                    <Link
                        v-if="can_edit"
                        :href="`/posts/${post.id}/edit`"
                        class="button button--primary"
                    >
                        Edit resep <span>✎</span>
                    </Link>
                </div>
            </div>

            <!-- Recipe Hero -->
            <div class="recipe-detail__hero">
                <div>
                    <p class="eyebrow">{{ post.category || 'NUSANTARA' }} / RESEP</p>
                    <h1>{{ post.title }}</h1>
                    <p class="recipe-detail__description">{{ post.description || post.content }}</p>

                    <div v-if="post.user" class="recipe-detail__author-tag">
                        <span>Ditulis oleh:</span>
                        <strong>{{ post.user.name }}</strong>
                    </div>

                    <div class="recipe-detail__meta">
                        <div>
                            <span>Waktu Masak</span>
                            <b>{{ post.cooking_time || '-' }} mnt</b>
                        </div>
                        <div>
                            <span>Tingkat</span>
                            <b>{{ post.difficulty || 'Rumahan' }}</b>
                        </div>
                        <div>
                            <span>Porsi Saji</span>
                            <div class="servings-scaler" title="Ubah porsi untuk menghitung ulang takaran bahan">
                                <button
                                    type="button"
                                    class="scaler-btn"
                                    @click="adjustServings(-1)"
                                    aria-label="Kurangi porsi"
                                >
                                    -
                                </button>
                                <span class="scaler-val">{{ currentServings }}</span>
                                <button
                                    type="button"
                                    class="scaler-btn"
                                    @click="adjustServings(1)"
                                    aria-label="Tambah porsi"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="recipe-detail__media">
                    <img
                        v-if="post.image"
                        :src="post.image"
                        :alt="post.title"
                        class="recipe-detail__img"
                    />
                    <div v-if="post.image" class="recipe-detail__overlay"></div>
                    <span class="recipe-detail__badge">{{ post.category || 'Nusantara' }}</span>
                    <b v-if="!post.image">✦</b>
                </div>
            </div>

            <!-- Cooking Timer Widget -->
            <div class="cooking-timer">
                <div class="cooking-timer__info">
                    <div class="cooking-timer__icon">⌛</div>
                    <div>
                        <strong>Timer Masak: {{ formattedTime }}</strong>
                        <small v-if="timerFinished" class="text-green-600 font-bold">Waktu memasak selesai! Silakan periksa masakan Anda.</small>
                        <small v-else-if="isTimerRunning">Timer sedang berjalan mundur...</small>
                        <small v-else>Estimasi durasi memasak: {{ post.cooking_time || 30 }} menit</small>
                    </div>
                </div>
                <div class="cooking-timer__actions">
                    <button
                        v-if="!isTimerRunning"
                        type="button"
                        class="button button--primary"
                        @click="startTimer"
                    >
                        {{ timerSeconds < initialSeconds.value && timerSeconds > 0 ? 'Lanjutkan' : 'Mulai Timer' }}
                    </button>
                    <button
                        v-else
                        type="button"
                        class="button button--dark"
                        @click="pauseTimer"
                    >
                        Jeda
                    </button>
                    <button
                        type="button"
                        class="button button--quiet"
                        @click="resetTimer"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Recipe Content Body -->
            <div class="recipe-detail__body">
                <!-- Ingredients Section -->
                <section>
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="eyebrow">01 / SIAPKAN</p>
                            <h2>Bahan-bahan</h2>
                        </div>
                        <span class="text-xs text-stone-500 italic">
                            (Klik bahan untuk mencentang)
                        </span>
                    </div>

                    <p v-if="currentServings !== baseServings" class="text-xs text-orange-600 mb-3 font-medium">
                        * Takaran telah disesuaikan otomatis untuk {{ currentServings }} porsi.
                    </p>

                    <div class="ingredient-list">
                        <div
                            v-for="(ingredient, idx) in ingredients"
                            :key="idx"
                            :class="['ingredient-item', { 'ingredient-item--checked': checkedIngredients.has(idx) }]"
                            @click="toggleIngredient(idx)"
                            role="checkbox"
                            :aria-checked="checkedIngredients.has(idx)"
                            tabindex="0"
                            @keydown.enter="toggleIngredient(idx)"
                            @keydown.space.prevent="toggleIngredient(idx)"
                        >
                            <span class="ingredient-box">
                                <span v-if="checkedIngredients.has(idx)">✓</span>
                            </span>
                            <span class="ingredient-text">
                                {{ scaleIngredient(ingredient) }}
                            </span>
                        </div>
                    </div>
                </section>

                <!-- Steps Section -->
                <section>
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="eyebrow">02 / MASAK</p>
                            <h2>Cara memasak</h2>
                        </div>
                        <span class="text-xs text-stone-500 italic">
                            (Tandai langkah yang sudah selesai)
                        </span>
                    </div>

                    <div class="step-list">
                        <div
                            v-for="(step, idx) in steps"
                            :key="idx"
                            :class="['step-item', { 'step-item--done': completedSteps.has(idx) }]"
                            @click="toggleStep(idx)"
                            tabindex="0"
                            @keydown.enter="toggleStep(idx)"
                            @keydown.space.prevent="toggleStep(idx)"
                        >
                            <span class="step-num">
                                {{ completedSteps.has(idx) ? '✓' : String(idx + 1).padStart(2, '0') }}
                            </span>
                            <div class="step-text flex-1">
                                {{ step.replace(/^\d+\.\s*/, '') }}
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Related Recipes Section -->
            <section v-if="related && related.length" class="related-recipes">
                <p class="eyebrow">REKOMENDASI LAIN</p>
                <h3>Resep serupa khas {{ post.category || 'Nusantara' }}</h3>

                <div class="recipe-grid">
                    <RecipeCard
                        v-for="rel in related"
                        :key="rel.id"
                        :post="rel"
                        :excerpt-limit="80"
                    />
                </div>
            </section>
        </div>
    </Layout>
</template>
