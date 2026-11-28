<script setup>
import BrandLogo from '@/Components/BrandLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="app-shell">
        <nav class="topbar">
            <div class="topbar__inner">
                <BrandLogo />
                <Link href="/" class="topbar__link">&larr; Kembali ke beranda</Link>
            </div>
        </nav>

        <main class="auth-container">
            <div class="auth-card">
                <slot />
            </div>
        </main>
    </div>
</template>
