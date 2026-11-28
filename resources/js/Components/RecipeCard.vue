<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
    showTools: {
        type: Boolean,
        default: false,
    },
    excerptLimit: {
        type: Number,
        default: 96,
    },
});

const emit = defineEmits(['delete']);

const imgFailed = ref(false);

const hasImage = computed(() => !!props.post.image && !imgFailed.value);

const excerpt = computed(() => {
    const text = props.post.description || props.post.content || 'Resep rumahan pilihan dari dapur Nusantara.';
    return text.length > props.excerptLimit ? `${text.slice(0, props.excerptLimit).trim()}...` : text;
});

const difficultyClass = computed(() => {
    const level = (props.post.difficulty || 'Rumahan').toLowerCase();
    if (level === 'mudah') return 'badge--mudah';
    if (level === 'sulit') return 'badge--sulit';
    return 'badge--sedang';
});
</script>

<template>
    <article class="recipe-card">
        <Link :href="`/posts/${post.id}`" class="recipe-card__art" :aria-label="`Buka resep ${post.title}`">
            <img
                v-if="hasImage"
                :src="post.image"
                :alt="post.title"
                class="recipe-card__img"
                loading="lazy"
                @error="imgFailed = true"
            />
            <div v-if="hasImage" class="recipe-card__overlay"></div>

            <div class="recipe-card__badges">
                <span class="recipe-card__cat">{{ post.category || 'Nusantara' }}</span>
                <span :class="['recipe-card__diff', difficultyClass]">
                    {{ post.difficulty || 'Rumahan' }}
                </span>
            </div>

            <b v-if="!hasImage" aria-hidden="true">{{ post.title?.slice(0, 1) || '✦' }}</b>
        </Link>

        <div class="recipe-card__body">
            <div class="recipe-card__meta">
                <span class="recipe-card__meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <polyline points="12 7 12 12 15 14" />
                    </svg>
                    {{ post.cooking_time || '-' }} menit
                </span>
                <span class="recipe-card__meta-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    {{ post.servings || '-' }} porsi
                </span>
            </div>

            <h3>
                <Link :href="`/posts/${post.id}`" class="recipe-card__title-link">
                    {{ post.title }}
                </Link>
            </h3>

            <div v-if="post.user" class="recipe-card__author">
                <span>oleh</span> <strong>{{ post.user.name }}</strong>
            </div>

            <p>{{ excerpt }}</p>

            <div class="recipe-card__footer">
                <Link :href="`/posts/${post.id}`" class="recipe-link">
                    Lihat resep <span aria-hidden="true">&rarr;</span>
                </Link>
                <div v-if="showTools && post.can_edit" class="recipe-card__tools">
                    <Link
                        :href="`/posts/${post.id}/edit`"
                        class="edit-link"
                        title="Edit resep"
                        aria-label="Edit resep"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                        </svg>
                    </Link>
                    <button
                        type="button"
                        @click.prevent="emit('delete', post.id)"
                        class="delete-link"
                        title="Hapus resep"
                        aria-label="Hapus resep"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </article>
</template>
