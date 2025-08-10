<template>
  <div class="graph-container">
    <p>BODY RECORD {{ date }}</p>
    <img src="https://i.imgur.com/4EDSAci.png" alt="Body record graph" style="width:100%;" />
  </div>
</template>
<script setup>
import { ref } from 'vue';
const date = ref('2021.05.21');
</script>
<style scoped>
.graph-container {
  background: #414141;
  color: #fff;
  padding: 20px;
}
</style>