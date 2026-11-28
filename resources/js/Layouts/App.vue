<script setup>
import SiteNav from '@/Components/SiteNav.vue';
import SiteFooter from '@/Components/SiteFooter.vue';
</script>

<template>
    <div class="app-shell">
        <SiteNav />
        <main class="page-container">
            <slot />
        </main>
        <SiteFooter />
    </div>
</template>
