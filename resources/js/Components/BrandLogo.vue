<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <Link class="brand" href="/" aria-label="Dapur Kita - kembali ke halaman awal">
        <span class="brand__mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" class="brand__svg">
                <path d="M3 12h18" />
                <path d="M5 12a7 7 0 0 1 14 0" />
                <path d="M12 5V3" />
                <path d="M9 12v4a3 3 0 0 0 6 0v-4" />
                <path d="M6 19h12" />
            </svg>
        </span>
        <span>
            <strong>Dapur Kita</strong>
            <small>RESEP / NUSANTARA</small>
        </span>
    </Link>
</template>
