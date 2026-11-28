<script setup>
/**
 * =============================================================================
 * Halaman Indeks Resep (Post/Index.vue) - Dapur Kita
 * =============================================================================
 * Menampilkan katalog lengkap resep dengan live search, filter multi-kategori,
 * filter tingkat kesulitan, filter resep cepat (<= 40 menit), filter resep milik
 * saya, serta sorting dinamis (Terbaru, Tercepat, Abjad A-Z).
 */
import RecipeCard from '@/Components/RecipeCard.vue';
import Layout from '../../Layouts/App.vue';
import { computed, ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';

// -----------------------------------------------------------------------------
// PROPS (Data yang diterima dari PostController@index via Inertia)
// -----------------------------------------------------------------------------
const props = defineProps({
    // Daftar semua resep masakan
    posts: {
        type: Array,
        default: () => [],
    },
    // Daftar nama kategori unik
    categories: {
        type: Array,
        default: () => [],
    },
    // Jumlah resep per kategori
    categoryCounts: {
        type: Object,
        default: () => ({}),
    },
    // Status apakah user berhak menambah resep baru (sudah login)
    can_create: Boolean,
    // Statistik ringkasan koleksi resep
    stats: {
        type: Object,
        default: () => ({
            total: 0,
            categories: 0,
            quickCount: 0,
            easyCount: 0,
            myCount: 0,
        }),
    },
    // Filter awal dari query string URL
    filters: {
        type: Object,
        default: () => ({
            q: '',
            category: 'Semua',
            difficulty: 'Semua',
            quick: false,
            mine: false,
        }),
    },
});

// Mengambil sesi user login dari shared props
const page = usePage();
const user = computed(() => page.props.auth.user);

// Daftar pilihan kategori dengan opsi 'Semua' di awal
const validCategories = computed(() => ['Semua', ...props.categories]);
const initialCategory = validCategories.value.includes(props.filters?.category)
    ? props.filters.category
    : 'Semua';

// -----------------------------------------------------------------------------
// STATE REAKTIF FILTER & PENCARIAN
// -----------------------------------------------------------------------------
const search = ref(props.filters?.q || '');
const activeCategory = ref(initialCategory);
const activeDifficulty = ref(['Semua', 'Mudah', 'Sedang', 'Sulit'].includes(props.filters?.difficulty) ? props.filters.difficulty : 'Semua');
const quickOnly = ref(!!props.filters?.quick);
const mineOnly = ref(!!props.filters?.mine && !!user.value);
const sortBy = ref('latest');

// Mendeteksi apakah ada penyaringan kriteria yang aktif
const hasActiveFilter = computed(() => {
    return search.value.trim() !== '' ||
        activeCategory.value !== 'Semua' ||
        activeDifficulty.value !== 'Semua' ||
        quickOnly.value ||
        mineOnly.value;
});

// -----------------------------------------------------------------------------
// PROSES FILTERING & SORTING DI SISI KLIEN (INSTAN TANPA RELOAD)
// -----------------------------------------------------------------------------
const filteredPosts = computed(() => {
    const query = search.value.trim().toLowerCase();

    const list = props.posts.filter((post) => {
        const matchesCategory = activeCategory.value === 'Semua' || post.category === activeCategory.value;
        const matchesDifficulty = activeDifficulty.value === 'Semua' || post.difficulty === activeDifficulty.value;
        const matchesQuick = !quickOnly.value || (post.cooking_time && post.cooking_time <= 40);
        const matchesMine = !mineOnly.value || (user.value && post.user_id === user.value.id);
        const matchesSearch = !query || `${post.title} ${post.description || ''} ${post.category || ''} ${post.ingredients || ''}`.toLowerCase().includes(query);

        return matchesCategory && matchesDifficulty && matchesQuick && matchesMine && matchesSearch;
    });

    // Pengurutan berdasarkan kriteria yang dipilih user
    if (sortBy.value === 'fastest') {
        return [...list].sort((a, b) => (a.cooking_time || 999) - (b.cooking_time || 999));
    }
    if (sortBy.value === 'title') {
        return [...list].sort((a, b) => (a.title || '').localeCompare(b.title || ''));
    }
    return list;
});

// Mereset semua nilai filter ke kondisi default
function resetFilters() {
    search.value = '';
    activeCategory.value = 'Semua';
    activeDifficulty.value = 'Semua';
    quickOnly.value = false;
    mineOnly.value = false;
    sortBy.value = 'latest';
}

// Konfirmasi dan eksekusi penghapusan resep
function deleteRecipe(id) {
    if (confirm('Hapus resep ini dari koleksi Dapur Kita?')) {
        router.delete(`/posts/${id}`);
    }
}
</script>

<template>
    <Layout>
        <Head title="Koleksi Resep &amp; Dasbor" />

        <div class="page-heading recipe-heading">
            <div>
                <p class="eyebrow">DAPUR NUSANTARA / KOLEKSI RESEP</p>
                <h1>Resep yang terasa<br><em>seperti rumah.</em></h1>
                <p class="lede">Kumpulan rasa Indonesia, dari masakan rumahan harian sampai sajian istimewa Nusantara.</p>
            </div>

            <div class="page-heading__actions">
                <Link v-if="can_create" href="/posts/create" class="button button--primary">
                    <span class="button__icon">+</span> Tambah resep
                </Link>
                <Link v-else href="/login" class="button button--primary" title="Masuk untuk membagikan resep">
                    <span class="button__icon">+</span> Bagikan resep
                </Link>
            </div>
        </div>

        <div v-if="$page.props.flash?.message" class="flash-message" role="alert">
            <span class="flash-message__icon">✓</span>
            {{ $page.props.flash.message }}
        </div>

        <!-- Personalized Chef Dashboard Strip -->
        <div v-if="user" class="chef-banner chef-banner--compact">
            <div class="chef-banner__info">
                <span class="chef-banner__avatar" aria-hidden="true">{{ user.name.slice(0, 1).toUpperCase() }}</span>
                <div>
                    <p class="chef-banner__title">Dapur <strong>{{ user.name }}</strong></p>
                    <p class="chef-banner__sub">
                        Anda mengelola <strong>{{ stats.myCount }}</strong> resep pribadi dari total {{ posts.length }} resep tersedia.
                    </p>
                </div>
            </div>
            <div class="chef-banner__actions">
                <button
                    type="button"
                    :class="['button', mineOnly ? 'button--dark' : 'button--outline']"
                    @click="mineOnly = !mineOnly"
                >
                    {{ mineOnly ? '✓ Menampilkan Resep Saya' : `Resep Saya (${stats.myCount})` }}
                </button>
                <Link href="/posts/create" class="button button--primary">+ Tulis Resep</Link>
            </div>
        </div>

        <!-- Balanced 4-Card KPI Strip -->
        <div class="kpi-grid kpi-grid--index">
            <button type="button" class="kpi-card kpi-card--coral" @click="resetFilters">
                <div class="kpi-card__head">
                    <span class="kpi-card__label">TOTAL RESEP</span>
                    <span class="kpi-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                        </svg>
                    </span>
                </div>
                <strong>{{ posts.length }}</strong>
                <span class="kpi-card__note">tampilkan semua koleksi</span>
            </button>

            <div class="kpi-card kpi-card--teal">
                <div class="kpi-card__head">
                    <span class="kpi-card__label">KATEGORI</span>
                    <span class="kpi-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                        </svg>
                    </span>
                </div>
                <strong>{{ categories.length }}</strong>
                <span class="kpi-card__note">wilayah &amp; kategori sajian</span>
            </div>

            <button type="button" class="kpi-card kpi-card--yellow" @click="quickOnly = !quickOnly">
                <div class="kpi-card__head">
                    <span class="kpi-card__label">MASAK CEPAT</span>
                    <span class="kpi-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <polyline points="12 7 12 12 15 14" />
                        </svg>
                    </span>
                </div>
                <strong>{{ stats.quickCount }}</strong>
                <span class="kpi-card__note">selesai dalam &le; 40 menit</span>
            </button>

            <button
                type="button"
                class="kpi-card kpi-card--sage"
                @click="activeDifficulty = activeDifficulty === 'Mudah' ? 'Semua' : 'Mudah'"
            >
                <div class="kpi-card__head">
                    <span class="kpi-card__label">TINGKAT MUDAH</span>
                    <span class="kpi-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l3 7h7l-5.5 4.2L18.5 21 12 16.8 5.5 21l2-7.8L2 9h7z" />
                        </svg>
                    </span>
                </div>
                <strong>{{ stats.easyCount }}</strong>
                <span class="kpi-card__note">cocok untuk masak harian</span>
            </button>
        </div>

        <section class="content-panel recipe-panel">
            <div class="panel-toolbar">
                <div>
                    <p class="eyebrow">RESEP PILIHAN</p>
                    <h2>Masak hari ini <span class="explorer-count-inline">({{ filteredPosts.length }} resep)</span></h2>
                </div>

                <div class="panel-toolbar__controls">
                    <label class="search-box">
                        <span aria-hidden="true">⌕</span>
                        <input v-model="search" type="search" placeholder="Cari resep atau bahan..." aria-label="Cari resep">
                    </label>
                    <select v-model="sortBy" class="sort-select" aria-label="Urutkan resep">
                        <option value="latest">Urutkan: Terbaru</option>
                        <option value="fastest">Waktu Tercepat</option>
                        <option value="title">Nama A–Z</option>
                    </select>
                </div>
            </div>

            <div class="explorer-controls">
                <div class="category-tabs">
                    <button
                        type="button"
                        :class="['category-tab', { 'category-tab--active': activeCategory === 'Semua' }]"
                        @click="activeCategory = 'Semua'"
                    >
                        Semua ({{ posts.length }})
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category"
                        type="button"
                        :class="['category-tab', { 'category-tab--active': activeCategory === category }]"
                        @click="activeCategory = category"
                    >
                        {{ category }}<template v-if="categoryCounts[category]"> ({{ categoryCounts[category] }})</template>
                    </button>
                </div>

                <div class="explorer-subfilters">
                    <div class="difficulty-pills" role="group" aria-label="Filter tingkat kesulitan">
                        <button
                            v-for="level in ['Semua', 'Mudah', 'Sedang', 'Sulit']"
                            :key="level"
                            type="button"
                            :class="['diff-pill', { 'is-active': activeDifficulty === level }]"
                            @click="activeDifficulty = level"
                        >
                            {{ level === 'Semua' ? 'Semua Tingkat' : level }}
                        </button>
                        <button
                            type="button"
                            :class="['diff-pill', { 'is-active': quickOnly }]"
                            @click="quickOnly = !quickOnly"
                        >
                            ⚡ &le; 40 mnt
                        </button>
                        <button
                            v-if="hasActiveFilter"
                            type="button"
                            class="diff-pill diff-pill--reset"
                            @click="resetFilters"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="filteredPosts.length" class="recipe-grid">
                <RecipeCard
                    v-for="post in filteredPosts"
                    :key="post.id"
                    :post="post"
                    :show-tools="true"
                    :excerpt-limit="105"
                    @delete="deleteRecipe"
                />
            </div>

            <div v-else class="empty-state">
                <div class="empty-state__shape">✦</div>
                <h3>{{ hasActiveFilter ? 'Resep tidak ditemukan' : 'Belum ada resep' }}</h3>
                <p>{{ hasActiveFilter ? 'Coba ubah kata kunci pencarian atau reset filter untuk melihat semua resep.' : 'Mulai bangun koleksi rasa dari dapurmu.' }}</p>
                <button v-if="hasActiveFilter" type="button" class="button button--dark" @click="resetFilters">
                    Reset semua filter
                </button>
                <Link v-else-if="can_create" href="/posts/create" class="button button--dark">
                    Tambah resep pertama <span>&rarr;</span>
                </Link>
                <Link v-else href="/login" class="button button--dark">
                    Masuk untuk menambahkan resep <span>&rarr;</span>
                </Link>
            </div>
        </section>
    </Layout>
</template>
