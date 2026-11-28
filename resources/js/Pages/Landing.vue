<script setup>
/**
 * =============================================================================
 * Halaman Utama (Landing.vue) - Aplikasi Dapur Kita
 * =============================================================================
 * Menampilkan tampilan beranda interaktif yang memadukan:
 * 1. Hero Spotlight Carousel resep unggulan dengan thumbnail & auto-rotation.
 * 2. Form pencarian cepat & quick category chips.
 * 3. Ringkasan metrik dapur (KPI Card) masakan Nusantara.
 * 4. Bento Grid kategori masakan khas Indonesia (Makanan Berat, Jajanan, Minuman).
 * 5. Live Recipe Explorer lengkap dengan filter kategori, tingkat kesulitan, dan resep cepat.
 */
import RecipeCard from '@/Components/RecipeCard.vue';
import SiteFooter from '@/Components/SiteFooter.vue';
import SiteNav from '@/Components/SiteNav.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

// -----------------------------------------------------------------------------
// PROPS (Data yang diterima dari backend Laravel via Inertia)
// -----------------------------------------------------------------------------
const props = defineProps({
    // 6 resep unggulan awal
    featuredPosts: {
        type: Array,
        default: () => [],
    },
    // Seluruh daftar resep untuk live explorer
    recipes: {
        type: Array,
        default: () => [],
    },
    // Resep terpilih untuk slider hero carousel
    spotlightPosts: {
        type: Array,
        default: () => [],
    },
    // Ringkasan per kategori untuk bento grid
    categorySummaries: {
        type: Array,
        default: () => [],
    },
    // Total resep di database
    totalPosts: {
        type: Number,
        default: 0,
    },
    // Total kategori aktif
    totalCategories: {
        type: Number,
        default: 0,
    },
    // Statistik lengkap dapur (total, resep cepat, resep mudah, resep saya)
    stats: {
        type: Object,
        default: () => ({
            totalPosts: 0,
            totalCategories: 0,
            quickCount: 0,
            easyCount: 0,
            avgTime: 0,
            myCount: 0,
        }),
    },
});

// Mengambil sesi user login dari shared props Inertia Breeze
const page = usePage();
const user = computed(() => page.props.auth.user);
const authed = computed(() => !!user.value);

// Koleksi resep gabungan untuk konsistensi fallback
const allRecipes = computed(() => (props.recipes?.length ? props.recipes : props.featuredPosts));
const spotlights = computed(() => (props.spotlightPosts?.length ? props.spotlightPosts : allRecipes.value.slice(0, 4)));

// =============================================================================
// LOGIKA HERO SPOTLIGHT CAROUSEL (ROTASI OTOMATIS & NAVIGASI)
// =============================================================================
const activeSpotlightIdx = ref(0);
const spotlightPaused = ref(false);
let spotlightTimer = null;

// Mengambil resep aktif pada carousel saat ini
const activeSpotlight = computed(() => spotlights.value[activeSpotlightIdx.value] || null);

// Berpindah langsung ke slide tertentu berdasarkan thumbnail klik
function selectSpotlight(index) {
    activeSpotlightIdx.value = index;
}

// Berpindah ke slide berikutnya (looping)
function nextSpotlight() {
    if (spotlights.value.length <= 1) return;
    activeSpotlightIdx.value = (activeSpotlightIdx.value + 1) % spotlights.value.length;
}

// Berpindah ke slide sebelumnya
function prevSpotlight() {
    if (spotlights.value.length <= 1) return;
    activeSpotlightIdx.value = (activeSpotlightIdx.value - 1 + spotlights.value.length) % spotlights.value.length;
}

// Mengaktifkan timer perputaran otomatis carousel setiap 6.5 detik
onMounted(() => {
    if (spotlights.value.length > 1) {
        spotlightTimer = setInterval(() => {
            if (!spotlightPaused.value) {
                nextSpotlight();
            }
        }, 6500);
    }
});

// Membersihkan timer saat komponen dihancurkan (mencegah memory leak)
onUnmounted(() => {
    if (spotlightTimer) clearInterval(spotlightTimer);
});

// =============================================================================
// LOGIKA EKSPLORER RESEP & LIVE FILTERING
// =============================================================================
const searchQuery = ref('');
const activeCategory = ref('Semua');
const activeDifficulty = ref('Semua');
const quickOnly = ref(false);
const showAllFiltered = ref(false);

// Menandai jika ada filter aktif selain kondisi default
const hasActiveFilter = computed(() => {
    return searchQuery.value.trim() !== '' ||
        activeCategory.value !== 'Semua' ||
        activeDifficulty.value !== 'Semua' ||
        quickOnly.value;
});

// Menghitung resep yang cocok dengan kriteria pencarian dan filter pengguna
const filteredRecipes = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    return allRecipes.value.filter((post) => {
        const matchesCategory = activeCategory.value === 'Semua' || post.category === activeCategory.value;
        const matchesDifficulty = activeDifficulty.value === 'Semua' || post.difficulty === activeDifficulty.value;
        const matchesQuick = !quickOnly.value || (post.cooking_time && post.cooking_time <= 40);
        const matchesSearch = !query || `${post.title} ${post.description || ''} ${post.category || ''} ${post.ingredients || ''}`.toLowerCase().includes(query);

        return matchesCategory && matchesDifficulty && matchesQuick && matchesSearch;
    });
});

// Mengatur batasan resep yang ditampilkan pada landing page (pagination visual)
const visibleRecipes = computed(() => {
    if (showAllFiltered.value || hasActiveFilter.value) {
        return filteredRecipes.value.slice(0, showAllFiltered.value ? 24 : 9);
    }
    return filteredRecipes.value.slice(0, 6);
});

// Menggulir tampilan secara halus menuju bagian katalog resep
function scrollToExplorer() {
    const el = document.getElementById('jelajah-resep');
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Memilih kategori cepat dari Bento Grid atau Hero Chips
function applyCategory(category) {
    activeCategory.value = category;
    scrollToExplorer();
}

// Tombol filter cepat untuk resep hemat waktu atau ramah pemula
function applyQuickFilter(type) {
    if (type === 'quick') {
        quickOnly.value = !quickOnly.value;
    } else if (type === 'easy') {
        activeDifficulty.value = activeDifficulty.value === 'Mudah' ? 'Semua' : 'Mudah';
    }
    scrollToExplorer();
}

// Mengembalikan seluruh filter ke kondisi awal
function resetFilters() {
    searchQuery.value = '';
    activeCategory.value = 'Semua';
    activeDifficulty.value = 'Semua';
    quickOnly.value = false;
    showAllFiltered.value = false;
}

// Aksi tombol cari pada hero banner
function handleHeroSearch() {
    scrollToExplorer();
}

// Menghapus resep dari landing page dengan konfirmasi
function deleteRecipe(id) {
    if (confirm('Hapus resep ini dari koleksi Dapur Kita?')) {
        router.delete(`/posts/${id}`, { preserveScroll: true });
    }
}

// Memotong deskripsi resep agar rapi pada spotlight hero
function shortSpotlightDesc(post) {
    const text = post?.description || post?.content || 'Resep rumahan pilihan dari dapur Nusantara.';
    return text.length > 108 ? `${text.slice(0, 108).trim()}...` : text;
}
</script>

<template>
    <div class="app-shell">
        <Head title="Beranda &amp; Dasbor Resep" />
        <SiteNav />

        <main class="page-container page-container--landing">
            <!-- 1. PERSONALIZED WELCOME STRIP (KHUSUS PENGGUNA TERAUTENTIKASI) -->
            <div v-if="authed" class="chef-banner">
                <div class="chef-banner__info">
                    <span class="chef-banner__avatar" aria-hidden="true">{{ user.name.slice(0, 1).toUpperCase() }}</span>
                    <div>
                        <p class="chef-banner__title">Selamat datang kembali, <strong>{{ user.name }}</strong></p>
                        <p class="chef-banner__sub">
                            Anda memiliki <strong>{{ stats.myCount }}</strong> resep di koleksi Dapur Kita. Siap memasak atau mencatat menu baru hari ini?
                        </p>
                    </div>
                </div>
                <div class="chef-banner__actions">
                    <Link href="/posts?mine=1" class="button button--outline">Resep Saya</Link>
                    <Link href="/posts/create" class="button button--primary">+ Tulis Resep</Link>
                </div>
            </div>

            <!-- Hero Bento Split -->
            <section class="landing-hero">
                <div class="landing-hero__copy">
                    <p class="eyebrow eyebrow--pill">
                        <span class="status-dot"></span>
                        DAPUR NUSANTARA / KOLEKSI PILIHAN
                    </p>
                    <h1>Resep rumahan,<br /><em>rasa yang mengikat.</em></h1>
                    <p class="lede">
                        Temukan {{ stats.totalPosts }} resep autentik dari berbagai daerah di Indonesia — lengkap dengan daftar bahan terukur, penyesuai porsi otomatis, dan timer masak.
                    </p>

                    <!-- Integrated Quick Search -->
                    <form class="hero-search" @submit.prevent="handleHeroSearch">
                        <label class="hero-search__field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                            <input
                                v-model="searchQuery"
                                type="search"
                                placeholder="Cari rendang, rawon, pempek, atau bahan..."
                                aria-label="Cari resep Nusantara"
                            />
                        </label>
                        <button type="submit" class="button button--primary hero-search__btn">Cari Resep</button>
                    </form>

                    <!-- Quick Discovery Chips -->
                    <div class="hero-chips">
                        <button
                            type="button"
                            :class="['hero-chip', { 'is-active': quickOnly }]"
                            @click="applyQuickFilter('quick')"
                        >
                            ⚡ Masak Cepat (&le; 40 mnt)
                        </button>
                        <button
                            type="button"
                            :class="['hero-chip', { 'is-active': activeDifficulty === 'Mudah' }]"
                            @click="applyQuickFilter('easy')"
                        >
                            ✓ Ramah Pemula
                        </button>
                        <button
                            v-for="cat in categorySummaries"
                            :key="cat.name"
                            type="button"
                            :class="['hero-chip', { 'is-active': activeCategory === cat.name }]"
                            @click="applyCategory(cat.name)"
                        >
                            {{ cat.name }} ({{ cat.count }})
                        </button>
                    </div>

                    <div class="landing-hero__actions">
                        <Link href="/posts" class="button button--dark">
                            Jelajahi semua koleksi <span class="button__icon">&rarr;</span>
                        </Link>
                        <Link v-if="!authed" href="/register" class="button button--outline">
                            Mulai berbagi resep
                        </Link>
                        <Link v-else href="/posts/create" class="button button--outline">
                            + Tambah resep baru
                        </Link>
                    </div>
                </div>

                <!-- Interactive Featured Dish Spotlight Deck -->
                <div
                    class="hero-spotlight"
                    @mouseenter="spotlightPaused = true"
                    @mouseleave="spotlightPaused = false"
                >
                    <template v-if="activeSpotlight">
                        <div class="hero-spotlight__stage">
                            <img
                                v-if="activeSpotlight.image"
                                :src="activeSpotlight.image"
                                :alt="activeSpotlight.title"
                                class="hero-spotlight__img"
                            />
                            <div class="hero-spotlight__scrim"></div>

                            <div class="hero-spotlight__top">
                                <span class="hero-spotlight__pill">
                                    ✦ RESEP PILIHAN
                                </span>
                                <div class="hero-spotlight__top-right">
                                    <span class="hero-spotlight__cat">{{ activeSpotlight.category || 'Nusantara' }}</span>
                                    <div v-if="spotlights.length > 1" class="hero-spotlight__arrows">
                                        <button type="button" class="spotlight-arrow" aria-label="Resep pilihan sebelumnya" @click="prevSpotlight">
                                            &lsaquo;
                                        </button>
                                        <button type="button" class="spotlight-arrow" aria-label="Resep pilihan berikutnya" @click="nextSpotlight">
                                            &rsaquo;
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="hero-spotlight__bottom">
                                <div class="hero-spotlight__meta">
                                    <span>{{ activeSpotlight.cooking_time || '-' }} menit</span>
                                    <span>{{ activeSpotlight.difficulty || 'Rumahan' }}</span>
                                    <span>{{ activeSpotlight.servings || '-' }} porsi</span>
                                </div>
                                <h2>
                                    <Link :href="`/posts/${activeSpotlight.id}`">{{ activeSpotlight.title }}</Link>
                                </h2>
                                <p>{{ shortSpotlightDesc(activeSpotlight) }}</p>
                                <div class="hero-spotlight__cta-row">
                                    <Link :href="`/posts/${activeSpotlight.id}`" class="button button--primary hero-spotlight__cta">
                                        Masak resep ini <span>&rarr;</span>
                                    </Link>
                                    <span v-if="activeSpotlight.user" class="hero-spotlight__author">
                                        oleh {{ activeSpotlight.user.name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div v-if="spotlights.length > 1" class="hero-spotlight__thumbs" role="tablist" aria-label="Pilih resep sorotan">
                            <button
                                v-for="(item, idx) in spotlights"
                                :key="item.id"
                                type="button"
                                role="tab"
                                :aria-selected="activeSpotlightIdx === idx"
                                :class="['spotlight-thumb', { 'is-active': activeSpotlightIdx === idx }]"
                                @click="selectSpotlight(idx)"
                            >
                                <img v-if="item.image" :src="item.image" :alt="item.title" class="spotlight-thumb__img" />
                                <span v-else class="spotlight-thumb__fallback">✦</span>
                                <span class="spotlight-thumb__text">
                                    <strong>{{ item.title.split('(')[0].trim() }}</strong>
                                    <small>{{ item.category }}</small>
                                </span>
                            </button>
                        </div>
                    </template>

                    <div v-else class="hero-art hero-art--fallback">
                        <span class="hero-art__badge">RESEP HARI INI</span>
                        <b>✦</b>
                        <div class="hero-art__foot">
                            <div class="hero-art__stat"><strong>{{ stats.totalPosts }}</strong><span>resep tersimpan</span></div>
                            <div class="hero-art__stat"><strong>{{ stats.totalCategories }}</strong><span>kategori rasa</span></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Balanced 4-Column Dashboard KPI Strip -->
            <section class="kpi-grid" aria-label="Ringkasan koleksi resep">
                <Link href="/posts" class="kpi-card kpi-card--coral">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">TOTAL RESEP</span>
                        <span class="kpi-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                            </svg>
                        </span>
                    </div>
                    <strong>{{ stats.totalPosts }}</strong>
                    <span class="kpi-card__note">resep Nusantara terkurasi &rarr;</span>
                </Link>

                <a href="#kategori-nusantara" class="kpi-card kpi-card--teal">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">KATEGORI SAJIAN</span>
                        <span class="kpi-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="14" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                            </svg>
                        </span>
                    </div>
                    <strong>{{ stats.totalCategories }}</strong>
                    <span class="kpi-card__note">pilihan hidangan &amp; jajanan</span>
                </a>

                <button type="button" class="kpi-card kpi-card--yellow" @click="applyQuickFilter('quick')">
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
                    <span class="kpi-card__note">siap dalam &le; 40 menit</span>
                </button>

                <button type="button" class="kpi-card kpi-card--sage" @click="applyQuickFilter('easy')">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">RAMAH PEMULA</span>
                        <span class="kpi-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2l3 7h7l-5.5 4.2L18.5 21 12 16.8 5.5 21l2-7.8L2 9h7z" />
                            </svg>
                        </span>
                    </div>
                    <strong>{{ stats.easyCount }}</strong>
                    <span class="kpi-card__note">resep mudah diikuti setiap hari</span>
                </button>
            </section>

            <!-- Category Bento Cards -->
            <section v-if="categorySummaries.length" id="kategori-nusantara" class="landing-section">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">JELAJAH KATEGORI</p>
                        <h2>Pilih berdasarkan selera</h2>
                    </div>
                    <Link href="/posts" class="recipe-link">Buka direktori penuh <span>&rarr;</span></Link>
                </div>

                <div class="category-bento-grid">
                    <button
                        v-for="cat in categorySummaries"
                        :key="cat.name"
                        type="button"
                        :class="['category-bento', `category-bento--${cat.accent}`, { 'is-active': activeCategory === cat.name }]"
                        @click="applyCategory(cat.name)"
                    >
                        <div class="category-bento__media">
                            <img v-if="cat.image" :src="cat.image" :alt="cat.name" loading="lazy" />
                            <span v-else>✦</span>
                        </div>
                        <div class="category-bento__body">
                            <div class="category-bento__top">
                                <h3>{{ cat.name }}</h3>
                                <span class="category-bento__count">{{ cat.count }} resep</span>
                            </div>
                            <p>{{ cat.subtitle }}</p>
                            <span class="category-bento__meta">Rata-rata ~{{ cat.avg_time }} menit &bull; Klik untuk saring</span>
                        </div>
                    </button>
                </div>
            </section>

            <!-- Interactive Recipe Explorer Dashboard Section -->
            <section id="jelajah-resep" class="landing-section">
                <div class="content-panel explorer-panel">
                    <div class="panel-toolbar explorer-toolbar">
                        <div>
                            <p class="eyebrow">ETALASE RESEP</p>
                            <h2>Mau masak apa hari ini?</h2>
                        </div>

                        <div class="explorer-toolbar__right">
                            <span class="explorer-count">
                                Menampilkan <strong>{{ visibleRecipes.length }}</strong> dari <strong>{{ filteredRecipes.length }}</strong> resep
                            </span>
                            <Link href="/posts" class="recipe-link">Lihat semua di Koleksi <span>&rarr;</span></Link>
                        </div>
                    </div>

                    <!-- Filter Controls -->
                    <div class="explorer-controls">
                        <div class="category-tabs explorer-tabs">
                            <button
                                type="button"
                                :class="['category-tab', { 'category-tab--active': activeCategory === 'Semua' }]"
                                @click="activeCategory = 'Semua'"
                            >
                                Semua ({{ allRecipes.length }})
                            </button>
                            <button
                                v-for="cat in categorySummaries"
                                :key="cat.name"
                                type="button"
                                :class="['category-tab', { 'category-tab--active': activeCategory === cat.name }]"
                                @click="activeCategory = cat.name"
                            >
                                {{ cat.name }} ({{ cat.count }})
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
                            </div>

                            <label class="search-box explorer-search">
                                <span aria-hidden="true">⌕</span>
                                <input
                                    v-model="searchQuery"
                                    type="search"
                                    placeholder="Filter judul atau bahan..."
                                    aria-label="Filter resep di beranda"
                                />
                            </label>
                        </div>
                    </div>

                    <div v-if="visibleRecipes.length" class="recipe-grid">
                        <RecipeCard
                            v-for="post in visibleRecipes"
                            :key="post.id"
                            :post="post"
                            :show-tools="authed"
                            @delete="deleteRecipe"
                        />
                    </div>

                    <div v-else class="empty-state">
                        <div class="empty-state__shape">✦</div>
                        <h3>{{ hasActiveFilter ? 'Tidak ada resep yang cocok' : 'Koleksi masih kosong' }}</h3>
                        <p>
                            {{ hasActiveFilter
                                ? 'Coba ubah kata kunci pencarian, kategori, atau matikan filter waktu cepat.'
                                : 'Jadi yang pertama menambahkan resep andalan ke Dapur Kita.' }}
                        </p>
                        <button v-if="hasActiveFilter" type="button" class="button button--dark" @click="resetFilters">
                            Reset semua filter
                        </button>
                        <Link v-else :href="authed ? '/posts/create' : '/register'" class="button button--dark">
                            Tambah resep pertama <span>&rarr;</span>
                        </Link>
                    </div>

                    <div v-if="filteredRecipes.length > 6" class="explorer-footer">
                        <button
                            v-if="!hasActiveFilter && !showAllFiltered && filteredRecipes.length > 6"
                            type="button"
                            class="button button--outline"
                            @click="showAllFiltered = true"
                        >
                            Tampilkan lebih banyak ({{ Math.min(filteredRecipes.length, 24) }} resep)
                        </button>
                        <button
                            v-else-if="showAllFiltered && !hasActiveFilter"
                            type="button"
                            class="button button--outline"
                            @click="showAllFiltered = false"
                        >
                            Ringkas tampilan
                        </button>

                        <Link
                            :href="hasActiveFilter ? `/posts?q=${encodeURIComponent(searchQuery)}&category=${encodeURIComponent(activeCategory)}` : '/posts'"
                            class="button button--primary"
                        >
                            Buka Koleksi Lengkap ({{ allRecipes.length }} Resep) <span>&rarr;</span>
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Value Pillars Matching Actual App Features -->
            <section class="landing-section">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">KENAPA DAPUR KITA</p>
                        <h2>Dirancang untuk dipakai langsung di dapur</h2>
                    </div>
                </div>
                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-card__icon feature-card__icon--coral" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 11l3 3L22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg>
                        </div>
                        <h3>Checklist Bahan &amp; Skala Porsi</h3>
                        <p>Centang bahan yang sudah disiapkan sambil memasak dan sesuaikan jumlah porsi — takaran dihitung ulang otomatis.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-card__icon feature-card__icon--teal" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <polyline points="12 7 12 12 15 14" />
                            </svg>
                        </div>
                        <h3>Timer Masak Terintegrasi</h3>
                        <p>Setiap halaman resep dilengkapi timer hitung mundur sesuai estimasi waktu masak serta penanda langkah selesai.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-card__icon feature-card__icon--yellow" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                            </svg>
                        </div>
                        <h3>Arsip Resep Keluarga</h3>
                        <p>Simpan resep andalan lengkap dengan foto masakan, cerita singkat, dan mode cetak rapi untuk koleksi pribadi Anda.</p>
                    </div>
                </div>
            </section>

            <!-- CTA Band -->
            <section class="cta-band">
                <div>
                    <p class="eyebrow">MULAI MALAM INI</p>
                    <h2>Dapur sudah menunggu.</h2>
                    <p>Masuk untuk mengelola koleksi resep pribadi, atau daftar gratis untuk mulai membagikan resep andalanmu ke seluruh Nusantara.</p>
                </div>
                <div class="cta-band__actions">
                    <Link v-if="!authed" href="/register" class="button button--primary">Daftar gratis</Link>
                    <Link :href="authed ? '/posts/create' : '/login'" class="button button--ghost">
                        {{ authed ? '+ Tambah resep' : 'Masuk dulu' }}
                    </Link>
                </div>
            </section>
        </main>

        <SiteFooter />
    </div>
</template>
