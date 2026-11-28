<script setup>
import SiteNav from '@/Components/SiteNav.vue';
import SiteFooter from '@/Components/SiteFooter.vue';
</script>

<template>
    <div class="app-shell">
        <SiteNav />

        <main class="page-container">
            <header v-if="$slots.header" class="page-heading">
                <slot name="header" />
            </header>

            <slot />
        </main>
        <SiteFooter />
    </div>
</template>
