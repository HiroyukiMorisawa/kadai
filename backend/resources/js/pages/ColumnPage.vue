<script setup>
import { ref } from 'vue';
import ColumnCard from '../components/ColumnCard.vue';

// モック用のデータ
const getDummyArticles = (count = 8) => {
  const articles = [];
  for (let i = 1; i <= count; i++) {
    articles.push({
      id: i,
      title: `魚を食べて頭もカラダも元気に！知っておきたい魚を食べるメリ…`,
      timestamp: '2021.05.17   23:25',
      thumbnail: '/storage/column_photos/column-1.png',
      tags: '#魚料理　#和食　#DHA'
    });
  }
  return articles;
};

const articles = ref(getDummyArticles());
const hasMore = ref(true);

const loadMore = () => {
  const newArticles = getDummyArticles(4);
  articles.value.push(...newArticles.map(a => ({ ...a, id: a.id + articles.value.length })));
  if (articles.value.length > 20) {
    hasMore.value = false;
  }
};
</script>

<template>
  <div class="column-page-wrapper">
    <section class="recommended-section">
      <div class="recommended-item">
        <p class="title">RECOMMENDED COLUMN</p>
        <p class="subtitle">オススメ</p>
      </div>
      <div class="recommended-item">
        <p class="title">RECOMMENDED DIET</p>
        <p class="subtitle">ダイエット</p>
      </div>
      <div class="recommended-item">
        <p class="title">RECOMMENDED BEAUTY</p>
        <p class="subtitle">美容</p>
      </div>
      <div class="recommended-item">
        <p class="title">RECOMMENDED HEALTH</p>
        <p class="subtitle">健康</p>
      </div>
    </section>

    <section class="column-list">
      <ColumnCard v-for="article in articles" :key="article.id" :article="article" />
    </section>

    <div class="load-more-container">
      <button v-if="hasMore" @click="loadMore" class="load-more-button">
        コラムをもっと見る
      </button>
    </div>
  </div>
</template>

<style scoped>
.column-page-wrapper {
  max-width: 960px;
  margin: 0 auto;
  padding: 20px;
}

.recommended-section {
  display: flex;
  justify-content: space-between;
  gap: 32px;
}

.recommended-item {
  background-color: #2E2E2E;
  color: #fff;
  text-align: center;
  padding: 24px;
  flex: 1;
}

.recommended-item .title {
  color: #FFCC21;
  font-family: 'Inter', sans-serif;
  font-size: 22px;
  margin: 0 0 8px 0;
}

.recommended-item .subtitle {
  font-size: 18px;
  margin: 0;
  border-top: 1px solid #fff;
  padding-top: 8px;
}

.column-list {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-top: 56px;
}

.load-more-container {
  text-align: center;
  margin-top: 24px;
}

.load-more-button {
  background: linear-gradient(135deg, #FFCC21, #FF963C);
  color: #fff;
  border: none;
  border-radius: 4px;
  padding: 12px 24px;
  font-size: 18px;
  cursor: pointer;
  width: 296px;
}
</style>