<template>
  <div>
    <h1>前后端分离项目</h1>
    <button @click="testBackend">测试后端接口</button>
    <div v-if="result" class="result">
      <h3>后端响应:</h3>
      <pre>{{ result }}</pre>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const result = ref('')

const testBackend = async () => {
  try {
    const response = await fetch('/api')
    if (!response.ok) {
      throw new Error('网络响应错误')
    }
    const data = await response.json()
    result.value = JSON.stringify(data, null, 2)
  } catch (error) {
    result.value = `错误: ${error.message}`
  }
}
</script>
