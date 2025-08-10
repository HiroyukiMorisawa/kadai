<script setup>
defineProps({
  article: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div class="column-card">
    <div class="card-image-wrapper">
      <img :src="article.thumbnail" :alt="article.title" />
      <span class="timestamp">{{ article.timestamp }}</span>
    </div>
    <p class="card-title">{{ article.title }}</p>
    <p class="card-tags">{{ article.tags }}</p>
  </div>
</template>

<style scoped>
.column-card {
  cursor: pointer;
}
.card-image-wrapper {
  position: relative;
}
.card-image-wrapper img {
  width: 100%;
  aspect-ratio: 1.5 / 1;
  object-fit: cover;
  display: block;
}
.timestamp {
  position: absolute;
  bottom: 0;
  left: 0;
  background-color: #FFCC21;
  color: #fff;
  padding: 4px 8px;
  font-size: 15px;
}
.card-title {
  color: #414141;
  font-size: 15px;
  line-height: 1.4;
  margin: 4px 0;
}
.card-tags {
  color: #FF963C;
  font-size: 12px;
  margin: 0;
}
</style>