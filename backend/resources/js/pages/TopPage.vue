<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import axios from 'axios';
import LineChart from '../components/LineChart.vue';
import MealInputDialog from '../components/MealInputDialog.vue';
import loadMoreButtonImg from '../../images/top/component_btn.png';

const isDialogVisible = ref(false);
const selectedMealType = ref('');
const mealHistory = ref([]);
const nextPageUrl = ref(null);
const isButtonVisible = ref(false);

const handleScroll = () => {
  if (window.scrollY > 300) {
    isButtonVisible.value = true;
  } else {
    isButtonVisible.value = false;
  }
};

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

onMounted(() => {
  fetchMealHistory('/api/meals');
  window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});

const fetchMealHistory = async (url) => {
  try {
    const response = await axios.get(url);
    mealHistory.value.push(...response.data.data);
    nextPageUrl.value = response.data.links.next;
  } catch (error) {
    console.error('食事履歴の取得に失敗しました:', error);
  }
};

const loadMoreMeals = () => {
  if (nextPageUrl.value) {
    fetchMealHistory(nextPageUrl.value);
  }
};

const openDialog = (mealType) => {
  selectedMealType.value = mealType;
  isDialogVisible.value = true;
};

const closeDialog = () => {
  isDialogVisible.value = false;
};

const handleSave = async (data) => {
  const formData = new FormData();
  formData.append('type', data.type);
  formData.append('content', data.content);
  if (data.photo) {
    formData.append('photo', data.photo);
  }
  try {
    await axios.post('/api/meals', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    alert('記録が保存されました！');
    closeDialog();
    mealHistory.value = [];
    nextPageUrl.value = null;
    fetchMealHistory('/api/meals');
  } catch (error) {
    if (error.response && error.response.status === 422) {
      const validationErrors = error.response.data.errors;
      let errorMessage = '入力内容にエラーがあります。\n';
      for (const key in validationErrors) {
        errorMessage += `- ${validationErrors[key].join('\n')}\n`;
      }
      alert(errorMessage);
    } else {
      console.error('API Error:', error);
      alert('記録の保存に失敗しました。');
    }
  }
};

const achievementRate = ref(75);
const progressStyle = computed(() => {
  return {
    background: `conic-gradient(white ${achievementRate.value}%, transparent ${achievementRate.value}%)`
  };
});

const chartData = ref({
  labels: ['6月', '7月', '8月', '9月', '10月', '11月', '12月', '1月', '2月', '3月', '4月', '5月'],
  datasets: [
    { label: '体重', data: [60, 61, 59, 58, 56, 57, 55, 56, 54, 55, 53, 52], borderColor: '#FFCC21', backgroundColor: 'transparent', tension: 0.3, pointRadius: 3, pointBackgroundColor: '#FFCC21' },
    { label: '体脂肪率', data: [25, 24, 24, 23, 22, 22, 21, 22, 21, 20, 19, 18], borderColor: '#8FE9D0', backgroundColor: 'transparent', tension: 0.3, pointRadius: 3, pointBackgroundColor: '#8FE9D0' },
  ],
});

const chartOptions = ref({
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false } },
  scales: {
    x: { ticks: { color: 'white' }, grid: { color: '#777777' } },
    y: { display: false },
  },
});
</script>

<template>
  <div>
    <MealInputDialog v-if="isDialogVisible" :meal-type="selectedMealType" @close="closeDialog" @save="handleSave" />

    <section class="main-visual">
      <div class="main-image-container">
        <div class="progress-circle" :style="progressStyle">
          <div class="progress-value">
            <span class="date-text">05/21</span>
            <span class="rate-text">75%</span>
          </div>
        </div>
      </div>
      <div class="main-graph-container">
        <LineChart :chart-data="chartData" :chart-options="chartOptions" />
      </div>
    </section>

    <section class="input-buttons-section">
      <div class="hexagon-button" @click="openDialog('Morning')">
        <div class="hexagon-icon meal-icon"></div>
        <span class="button-text">Morning</span>
      </div>
      <div class="hexagon-button" @click="openDialog('Lunch')">
        <div class="hexagon-icon meal-icon"></div>
        <span class="button-text">Lunch</span>
      </div>
      <div class="hexagon-button" @click="openDialog('Dinner')">
        <div class="hexagon-icon meal-icon"></div>
        <span class="button-text">Dinner</span>
      </div>
      <div class="hexagon-button" @click="openDialog('Snack')">
        <div class="hexagon-icon snack-icon"></div>
        <span class="button-text">Snack</span>
      </div>
    </section>

    <section class="meal-history-wrapper">
      <div class="meal-history">
        <div v-for="meal in mealHistory" :key="meal.id" class="meal-item">
          <img :src="meal.photo_url" :alt="meal.type" />
          <p>{{ meal.recorded_date.replace(/-/g, '.') }}.{{ meal.type }}</p>
        </div>
      </div>
      <div class="load-more-container">
        <button v-if="nextPageUrl" @click="loadMoreMeals" class="load-more-button">
          <img :src="loadMoreButtonImg" alt="食事記録をもっと見る" />
        </button>
      </div>
    </section>

    <Transition name="fade">
      <button v-if="isButtonVisible" @click="scrollToTop" class="back-to-top-button">
        <img src="../../images/top/component_scroll.png" alt="トップに戻る" class="btt-icon" />
      </button>
    </Transition>
  </div>
</template>

<style scoped>
.main-visual {
  display: flex;
  height: 312px;
}

.main-image-container {
  width: 50%;
  position: relative;
  background-image: url('../../images/top/main.png');
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
  display: flex;
  justify-content: center;
  align-items: center;
}

.progress-circle {
  width: 180px;
  height: 180px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
}

.progress-value {
  width: 170px;
  height: 170px;
  border-radius: 50%;
  background-color: #414141;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  flex-direction: column;
}

.date-text {
  font-family: 'Inter', sans-serif;
  font-size: 18px;
}

.rate-text {
  font-family: 'Inter', sans-serif;
  font-size: 25px;
  font-weight: bold;
}

.main-graph-container {
  width: 50%;
  background: #2E2E2E;
  padding: 24px 32px;
  box-sizing: border-box;
}

.input-buttons-section {
  display: flex;
  justify-content: center;
  gap: 84px;
  padding: 24px 0;
  background-color: #fff;
}

.hexagon-button {
  width: 116px;
  height: 134px;
  background: linear-gradient(135deg, #FFCC21, #FF963C);
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: #fff;
  font-size: 20px;
  cursor: pointer;
  position: relative;
  clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
}

.hexagon-icon {
  width: 48px;
  height: 48px;
  background-size: contain;
  background-position: center;
  background-repeat: no-repeat;
}

.meal-icon {
  background-image: url('../../images/top/icon_meal.png');
}

.snack-icon {
  background-image: url('../../images/top/icon_snack.png');
}

.button-text {
  margin-top: 8px;
}

.meal-history-wrapper {
  max-width: 960px;
  margin: 0 auto;
  padding: 20px;
}

.meal-history {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
}

.meal-item {
  position: relative;
}

.meal-item img {
  width: 100%;
  aspect-ratio: 1 / 1;
  object-fit: cover;
  display: block;
}

.meal-item p {
  position: absolute;
  bottom: 0;
  left: 0;
  background-color: #FFCC21;
  color: #fff;
  padding: 4px;
  margin: 0;
}

.load-more-container {
  text-align: center;
  margin-top: 24px;
}

.load-more-button {
  background: transparent;
  border: none;
  padding: 0;
  cursor: pointer;
}

.load-more-button img {
  width: 296px;
  height: auto;
}

.back-to-top-button {
  position: fixed;
  bottom: 40px;
  right: 40px;
  width: 96px;
  height: 96px;
  border-radius: 50%;
  background-color: transparent;
  border: none;
  display: flex;
  justify-content: center;
  align-items: center;
  cursor: pointer;
  z-index: 100;
  padding: 0;
}

.btt-icon {
  width: 100%;
  height: 100%;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>