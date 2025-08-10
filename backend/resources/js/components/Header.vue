<script setup>
import { ref } from 'vue';
import logoUrl from '../../images/header/healthy_logo.png';
import recordIcon from '../../images/header/icon_record.png';
import challengeIcon from '../../images/header/icon_challenge.png';
import infoIcon from '../../images/header/icon_info.png';

const isMenuOpen = ref(false);

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value;
};
</script>

<template>
  <header class="header">
    <router-link to="/" class="logo">
      <img :src="logoUrl" alt="Healthy Logo">
    </router-link>

    <div class="navigation-menu">
      <nav class="main-nav">
        <router-link to="/record" class="nav-link">
          <img :src="recordIcon" alt="自分の記録" class="nav-icon" />
          自分の記録
        </router-link>
        <router-link to="/challenge" class="nav-link">
          <img :src="challengeIcon" alt="チャレンジ" class="nav-icon" />
          チャレンジ
        </router-link>
        <router-link to="/notification" class="nav-link">
          <img :src="infoIcon" alt="お知らせ" class="nav-icon" />
          お知らせ
        </router-link>
      </nav>

      <div class="menu-container">
        <div @click="toggleMenu" class="menu-icon">
          <svg v-if="!isMenuOpen" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
            <path d="M3 8H29" stroke="#FF963C" stroke-width="3" stroke-linecap="round"/>
            <path d="M3 16H29" stroke="#FF963C" stroke-width="3" stroke-linecap="round"/>
            <path d="M3 24H29" stroke="#FF963C" stroke-width="3" stroke-linecap="round"/>
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
            <path d="M8 8L24 24" stroke="#FF963C" stroke-width="3" stroke-linecap="round"/>
            <path d="M8 24L24 8" stroke="#FF963C" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </div>

        <div v-if="isMenuOpen" class="dropdown-menu">
          <router-link to="/record" @click="toggleMenu">自分の記録</router-link>
          <router-link to="/challenge" @click="toggleMenu">体重グラフ</router-link>
          <router-link to="#" @click="toggleMenu">目標設定</router-link>
          <router-link to="#" @click="toggleMenu">選択中のコース</router-link>
          <router-link to="/column" @click="toggleMenu">コラム一覧</router-link>
          <router-link to="#" @click="toggleMenu">設定</router-link>
        </div>
      </div>
    </div>
  </header>
</template>

<style scoped>
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 40px;
  height: 64px;
  background: #2E2E2E;
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 100;
  box-sizing: border-box;
}
.logo img {
  height: 32px;
  vertical-align: middle;
}
.navigation-menu {
  display: flex;
  align-items: center;
}
.main-nav {
  display: flex;
  align-items: center;
}
.nav-link {
  display: flex;
  align-items: center;
  margin-left: 32px;
  color: white;
  text-decoration: none;
  font-family: "Noto Sans JP", sans-serif;
  font-weight: 300;
}
.nav-icon {
  width: 24px;
  height: 24px;
  margin-right: 8px;
}
.menu-container {
  position: relative;
  margin-left: 60px;
}
.menu-icon {
  cursor: pointer;
}
.dropdown-menu {
  position: absolute;
  top: 56px;
  right: 0;
  background-color: #777;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  width: 280px;
  z-index: 200;
}
.dropdown-menu a {
  display: block;
  padding: 24px 32px;
  color: white;
  text-decoration: none;
  border-bottom: 1px solid rgba(255,255,255,0.15);
  font-family: "Noto Sans JP", sans-serif;
}
.dropdown-menu a:last-child {
  border-bottom: none;
}
.dropdown-menu a:hover {
  background-color: #FF963C;
}
</style>