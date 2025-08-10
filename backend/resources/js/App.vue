<script setup>
import AppHeader from './components/Header.vue';
import AppFooter from './components/Footer.vue';
</script>

<template>
  <div id="app-wrapper">
    <AppHeader />
    <main>
      <router-view></router-view>
    </main>
    <AppFooter />
  </div>
</template>

<style>
/* アプリ全体の基本的なスタイルをここに記述 */
body {
  margin: 0;
  font-family: sans-serif;
}
main {
  padding-top: 64px; /* ヘッダーの高さ分 */
  padding-bottom: 120px; /* フッターの高さ分 */
}
</style>