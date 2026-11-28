<script setup>
import BrandLogo from '@/Components/BrandLogo.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const currentUrl = computed(() => page.url || '/');
const mobileMenuOpen = ref(false);

const isHome = computed(() => currentUrl.value === '/' || currentUrl.value.startsWith('/?'));
const isCollection = computed(() => currentUrl.value.startsWith('/posts') && !currentUrl.value.startsWith('/posts/create'));
const isCreate = computed(() => currentUrl.value.startsWith('/posts/create'));
const isProfile = computed(() => currentUrl.value.startsWith('/profile'));

const logout = () => {
    mobileMenuOpen.value = false;
    useForm().post(route('logout'));
};

const closeMenu = () => {
    mobileMenuOpen.value = false;
};
</script>

<template>
    <nav class="topbar" aria-label="Navigasi utama">
        <div class="topbar__inner">
            <div class="topbar__left">
                <BrandLogo />

                <div class="topbar__nav">
                    <Link href="/" :class="['topbar__nav-link', { 'is-active': isHome }]">
                        Beranda
                    </Link>
                    <Link href="/posts" :class="['topbar__nav-link', { 'is-active': isCollection }]">
                        Koleksi Resep
                    </Link>
                    <Link v-if="user" href="/posts/create" :class="['topbar__nav-link', { 'is-active': isCreate }]">
                        + Tambah Resep
                    </Link>
                </div>
            </div>

            <div v-if="user" class="topbar__actions">
                <span class="topbar__user" :title="user.email">
                    <span class="status-dot"></span>
                    <span>{{ user.name }}</span>
                </span>
                <Link href="/profile" :class="['topbar__link', { 'is-active': isProfile }]">Profil</Link>
                <button type="button" class="button button--outline topbar__logout" @click="logout">Keluar</button>
            </div>

            <div v-else class="topbar__actions">
                <Link href="/login" class="topbar__link">Masuk</Link>
                <Link href="/register" class="button button--primary">Daftar Gratis</Link>
            </div>

            <button
                type="button"
                class="topbar__toggle"
                :aria-expanded="mobileMenuOpen"
                aria-label="Buka menu navigasi"
                @click="mobileMenuOpen = !mobileMenuOpen"
            >
                <svg v-if="!mobileMenuOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="4" y1="7" x2="20" y2="7" />
                    <line x1="4" y1="12" x2="20" y2="12" />
                    <line x1="4" y1="17" x2="20" y2="17" />
                </svg>
                <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <div v-if="mobileMenuOpen" class="topbar__drawer">
            <div class="topbar__drawer-links">
                <Link href="/" :class="['topbar__drawer-link', { 'is-active': isHome }]" @click="closeMenu">
                    Beranda
                </Link>
                <Link href="/posts" :class="['topbar__drawer-link', { 'is-active': isCollection }]" @click="closeMenu">
                    Koleksi Resep
                </Link>
                <template v-if="user">
                    <Link href="/posts/create" :class="['topbar__drawer-link', { 'is-active': isCreate }]" @click="closeMenu">
                        + Tambah Resep
                    </Link>
                    <Link href="/profile" :class="['topbar__drawer-link', { 'is-active': isProfile }]" @click="closeMenu">
                        Profil ({{ user.name }})
                    </Link>
                    <button type="button" class="button button--outline topbar__drawer-btn" @click="logout">
                        Keluar dari akun
                    </button>
                </template>
                <template v-else>
                    <Link href="/login" class="topbar__drawer-link" @click="closeMenu">
                        Masuk
                    </Link>
                    <Link href="/register" class="button button--primary topbar__drawer-btn" @click="closeMenu">
                        Daftar Gratis
                    </Link>
                </template>
            </div>
        </div>
    </nav>
</template>
