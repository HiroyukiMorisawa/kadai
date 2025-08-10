<script setup>
import { ref } from 'vue';

const props = defineProps({
  mealType: {
    type: String,
    required: true,
  },
  isSaving: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['close', 'save']);

const mealContent = ref('');
const selectedFile = ref(null);
const imagePreviewUrl = ref('');

const handleFileUpload = (event) => {
  const file = event.target.files[0];
  if (!file) return;

  selectedFile.value = file;
  imagePreviewUrl.value = URL.createObjectURL(file);
};

const saveRecord = () => {
  emit('save', {
    type: props.mealType,
    content: mealContent.value,
    photo: selectedFile.value,
  });
};
</script>

<template>
  <div class="dialog-overlay" @click.self="emit('close')">
    <div class="dialog-content">
      <h2>{{ mealType }}の記録</h2>
      <div class="form-group">
        <label for="photo-upload">写真を追加</label>
        <input id="photo-upload" type="file" @change="handleFileUpload" accept="image/*" />
        <div v-if="imagePreviewUrl" class="image-preview">
          <img :src="imagePreviewUrl" alt="選択した画像のプレビュー" />
        </div>
      </div>
      <div class="form-group">
        <label for="meal-content">食事内容</label>
        <textarea id="meal-content" v-model="mealContent" rows="4"></textarea>
      </div>
      <div class="dialog-actions">
        <button class="btn-cancel" @click="emit('close')" :disabled="isSaving">キャンセル</button>
        <button class="btn-save" @click="saveRecord" :disabled="isSaving">
          <span v-if="isSaving" class="spinner"></span>
          <span v-else>記録する</span>
        </button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dialog-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.dialog-content {
  background: white;
  padding: 24px;
  border-radius: 8px;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

h2 {
  margin-top: 0;
  text-align: center;
  color: #414141;
}

.form-group {
  margin-bottom: 16px;
}

.form-group label {
  display: block;
  margin-bottom: 4px;
  color: #555;
}

.form-group textarea,
.form-group input {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

.image-preview {
  margin-top: 16px;
  text-align: center;
}

.image-preview img {
  max-width: 100%;
  max-height: 200px;
  border-radius: 4px;
}

.dialog-actions {
  display: flex;
  justify-content: flex-end;
  gap: 16px;
  margin-top: 24px;
}

.dialog-actions button {
  border: none;
  padding: 8px 16px;
  border-radius: 4px;
  cursor: pointer;
  min-width: 90px;
}

.dialog-actions button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-cancel {
  background-color: #eee;
}

.btn-save {
  background-color: #FF963C;
  color: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
}

.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
</style>