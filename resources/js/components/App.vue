<template>
    <div v-if="article" class="alert alert-primary shadow"
         style="position:fixed; right:20px; bottom:20px; z-index:1000">
        Добавлена новая статья:
        <strong><a :href="`/articles/${article.id}`">{{ article.title }}</a></strong>
        <button type="button" class="btn-close ms-3" @click="article = null"></button>
    </div>
</template>

<script>
export default {
    data() {
        return { article: null };
    },
    created() {
        window.Echo.channel('test').listen('NewArticleEvent', (event) => {
            this.article = event.article;
        });
    },
};
</script>