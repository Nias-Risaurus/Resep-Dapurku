<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dasbor" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="eyebrow">DAPUR KITA / DASBOR</p>
                <h1>Selamat datang<br><em>di dapurmu.</em></h1>
            </div>
            <Link href="/posts/create" class="button button--primary">+ Tambah resep</Link>
        </template>

        <div class="content-panel">
            <div class="empty-state">
                <div class="empty-state__shape">✦</div>
                <h3>Akun Anda siap digunakan</h3>
                <p>Jelajahi seluruh koleksi resep Nusantara atau bagikan resep andalan keluarga Anda sekarang.</p>
                <div class="landing-hero__actions">
                    <Link href="/posts" class="button button--dark">Lihat Koleksi Resep &rarr;</Link>
                    <Link href="/" class="button button--outline">Ke Beranda</Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
