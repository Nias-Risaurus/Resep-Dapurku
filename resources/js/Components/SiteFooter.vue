<script setup>
import BrandLogo from '@/Components/BrandLogo.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const user = computed(() => usePage().props.auth.user);
</script>

<template>
    <footer class="site-footer">
        <div class="site-footer__inner">
            <div class="site-footer__brand">
                <BrandLogo />
                <p>Kumpulan resep masakan rumahan dan kuliner khas Nusantara dengan takaran jelas serta panduan langkah yang mudah diikuti.</p>
            </div>

            <div class="site-footer__cols">
                <div class="site-footer__col">
                    <h4>Jelajah</h4>
                    <Link href="/">Beranda</Link>
                    <Link href="/posts">Semua Resep</Link>
                    <Link href="/posts?quick=1">Masak Cepat (&le; 40 mnt)</Link>
                </div>
                <div class="site-footer__col">
                    <h4>Kategori</h4>
                    <Link href="/posts?category=Makanan+Berat">Makanan Berat</Link>
                    <Link href="/posts?category=Jajanan">Jajanan</Link>
                    <Link href="/posts?category=Minuman">Minuman</Link>
                </div>
                <div class="site-footer__col">
                    <h4>Akun Dapur</h4>
                    <template v-if="user">
                        <Link href="/posts/create">+ Tambah Resep</Link>
                        <Link href="/posts?mine=1">Resep Saya</Link>
                        <Link href="/profile">Pengaturan Profil</Link>
                    </template>
                    <template v-else>
                        <Link href="/login">Masuk</Link>
                        <Link href="/register">Daftar Gratis</Link>
                    </template>
                </div>
            </div>
        </div>

        <div class="site-footer__bottom">
            <span>Dapur Kita <em>/</em> Resep pilihan Indonesia untuk meja makan setiap hari.</span>
            <span>Nusantara Culinary Archive</span>
        </div>
    </footer>
</template>
