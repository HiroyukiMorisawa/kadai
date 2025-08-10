<script setup>
import LineChart from '../components/LineChart.vue';
import { ref, watch } from 'vue';

const yearData = {
  labels: ['6月', '7月', '8月', '9月', '10月', '11月', '12月', '1月', '2月', '3月', '4月', '5月'],
  datasets: [
    { label: '体重(kg)', data: [60, 61, 59, 58, 56, 57, 55, 56, 54, 55, 53, 52], borderColor: '#FFCC21', backgroundColor: '#FFCC21', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#FFCC21', pointHoverRadius: 7 },
    { label: '体脂肪率(%)', data: [25, 24, 24, 23, 22, 22, 21, 22, 21, 20, 19, 18], borderColor: '#8FE9D0', backgroundColor: '#8FE9D0', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#8FE9D0', pointHoverRadius: 7 },
  ],
};
const monthData = {
  labels: ['1週', '2週', '3週', '4週'],
  datasets: [
    { label: '体重(kg)', data: [53, 53.2, 52.8, 52], borderColor: '#FFCC21', backgroundColor: '#FFCC21', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#FFCC21', pointHoverRadius: 7 },
    { label: '体脂肪率(%)', data: [19, 19.1, 18.9, 18], borderColor: '#8FE9D0', backgroundColor: '#8FE9D0', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#8FE9D0', pointHoverRadius: 7 },
  ],
};
const weekData = {
  labels: ['1日','2日','3日','4日','5日','6日','7日'],
  datasets: [
    { label: '体重(kg)', data: [53, 53.2, 52.8, 52, 52, 52, 52], borderColor: '#FFCC21', backgroundColor: '#FFCC21', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#FFCC21', pointHoverRadius: 7 },
    { label: '体脂肪率(%)', data: [19, 19.1, 18.9, 18, 18, 18, 18], borderColor: '#8FE9D0', backgroundColor: '#8FE9D0', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#8FE9D0', pointHoverRadius: 7 },
  ],
};
const dayData = {
  labels: ['7時','8時','9時','10時'],
  datasets: [
    { label: '体重(kg)', data: [53, 53.2, 52.8, 52], borderColor: '#FFCC21', backgroundColor: '#FFCC21', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#FFCC21', pointHoverRadius: 7 },
    { label: '体脂肪率(%)', data: [19, 19.1, 18.9, 18], borderColor: '#8FE9D0', backgroundColor: '#8FE9D0', tension: 0.1, pointRadius: 4, pointBackgroundColor: '#8FE9D0', pointHoverRadius: 7 },
  ],
};

const chartData = ref(yearData);

const chartOptions = ref({
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false } },
  scales: {
    x: { ticks: { color: 'white' }, grid: { color: '#777777' } },
    y: { display: false },
  },
});

const activePeriod = ref('year');

const selectPeriod = (period) => {
  activePeriod.value = period;
};

watch(activePeriod, (newPeriod) => {
  if (newPeriod === 'year') {
    chartData.value = yearData;
  } else if (newPeriod === 'month') {
    chartData.value = monthData;
  } else if (newPeriod === 'week') {
    chartData.value = weekData;
  } else if (newPeriod === 'day') {
    chartData.value = dayData;
  }
});
</script>

<template>
  <div class="record-page">
    <section class="record-selector-section">
      <a href="#body-record" class="record-button body-record-bg"></a>
      <a href="#my-exercise" class="record-button my-exercise-bg"></a>
      <a href="#my-diary" class="record-button my-diary-bg"></a>
    </section>

    <div id="body-record" class="graph-section">
      <div class="graph-header">
        <span>BODY<br>RECORD</span>
        <span>2021.05.21</span>
      </div>
      <div class="chart-container">
        <LineChart :chart-data="chartData" :chart-options="chartOptions" />
      </div>
      <div class="time-period-selector">
        <button @click="selectPeriod('day')" :class="{ active: activePeriod === 'day' }">日</button>
        <button @click="selectPeriod('week')" :class="{ active: activePeriod === 'week' }">週</button>
        <button @click="selectPeriod('month')" :class="{ active: activePeriod === 'month' }">月</button>
        <button @click="selectPeriod('year')" :class="{ active: activePeriod === 'year' }">年</button>
      </div>
    </div>

    <div id="my-exercise" class="exercise-log">
      <h2>MY EXERCISE</h2>
      <ul>
        <li v-for="n in 8" :key="n">
          <p>家事全般（立位・軽い） 10min</p>
          <span>26kcal</span>
        </li>
      </ul>
    </div>
    <div id="my-diary" class="diary">
      <h2>MY DIARY</h2>
      <div v-for="n in 4" :key="n" class="diary-entry">
        <h3>2021.05.21</h3>
        <p>私の日記の記録が一部表示されます。テキストが長い場合は...以下略</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.record-page {
  padding: 40px;
  max-width: 960px;
  margin: 0 auto;
}
.record-selector-section {
  display: flex;
  justify-content: center;
  gap: 48px;
  margin-bottom: 56px;
}
.record-button {
  border: 24px solid #FFCC21;
  width: 288px;
  height: 288px;
  text-decoration: none;
  background-size: cover;
  background-position: center;
  box-sizing: border-box;
}
.body-record-bg {
  background-image: url('../../images/myrecord/body_record.png');
}
.my-exercise-bg {
  background-image: url('../../images/myrecord/my_exercise.png');
}
.my-diary-bg {
  background-image: url('../../images/myrecord/my_diary.png');
}
.graph-section {
  background-color: #414141;
  padding: 16px 24px;
  color: #fff;
}
.graph-header {
  display: flex;
  align-items: center;
  gap: 24px;
  font-size: 15px;
}
.graph-header span:last-child {
  font-size: 22px;
}
.chart-container {
  height: 280px;
  margin-top: 8px;
}
.time-period-selector {
  display: flex;
  justify-content: flex-start;
  gap: 16px;
  margin-top: 16px;
}
.time-period-selector button {
  background-color: #fff;
  color: #FF963C;
  border: none;
  border-radius: 11px;
  padding: 4px 24px;
  cursor: pointer;
  font-size: 15px;
}
.time-period-selector button.active {
  background-color: #FF963C;
  color: #fff;
}
.exercise-log {
  background: #414141;
  color: #fff;
  padding: 20px;
  margin-top: 56px;
}
.exercise-log ul {
  list-style: none;
  padding: 0;
  columns: 2;
  column-gap: 40px;
}
.exercise-log li {
  display: flex;
  justify-content: space-between;
  border-bottom: 1px solid #777;
  padding: 8px 0;
  margin-bottom: 8px;
}
.diary {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  margin-top: 56px;
}
.diary-entry {
  border: 2px solid #707070;
  padding: 16px;
}
</style>