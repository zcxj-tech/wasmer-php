<template>
  <div class="app">
    <h1>用户管理系统</h1>
    
    <!-- 添加用户表单 -->
    <div class="add-user-form">
      <h2>添加用户</h2>
      <input v-model="newUser.name" placeholder="用户名" />
      <input v-model="newUser.email" placeholder="邮箱" />
      <button @click="addUser">添加用户</button>
    </div>
    
    <!-- 用户列表 -->
    <div class="user-list">
      <h2>用户列表</h2>
      <button @click="loadUsers">刷新用户列表</button>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>姓名</th>
            <th>邮箱</th>
            <th>创建时间</th>
            <th>操作</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id">
            <td>{{ user.id }}</td>
            <td>{{ user.name }}</td>
            <td>{{ user.email }}</td>
            <td>{{ user.created_at }}</td>
            <td>
              <button @click="deleteUser(user.id)" class="delete-btn">删除</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    
    <!-- 系统信息测试 -->
    <div class="system-test">
      <h2>系统测试</h2>
      <button @click="testBackend">测试后端接口</button>
      <div v-if="result" class="result">
        <h3>后端响应:</h3>
        <pre>{{ result }}</pre>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const result = ref('')
const users = ref([])
const newUser = ref({ name: '', email: '' })

// 测试后端接口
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

// 加载用户列表
const loadUsers = async () => {
  try {
    const response = await fetch('/api/users')
    if (!response.ok) {
      throw new Error('网络响应错误')
    }
    const data = await response.json()
    if (data.success) {
      users.value = data.data
    }
  } catch (error) {
    alert(`加载用户失败: ${error.message}`)
  }
}

// 添加用户
const addUser = async () => {
  if (!newUser.value.name || !newUser.value.email) {
    alert('请输入用户名和邮箱')
    return
  }
  
  try {
    const response = await fetch('/api/users', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(newUser.value)
    })
    
    if (!response.ok) {
      throw new Error('网络响应错误')
    }
    
    const data = await response.json()
    if (data.success) {
      // 重新加载用户列表
      await loadUsers()
      // 清空表单
      newUser.value = { name: '', email: '' }
    } else {
      alert(data.message)
    }
  } catch (error) {
    alert(`添加用户失败: ${error.message}`)
  }
}

// 删除用户
const deleteUser = async (id) => {
  if (!confirm('确定要删除这个用户吗？')) {
    return
  }
  
  try {
    const response = await fetch(`/api/users/${id}`, {
      method: 'DELETE'
    })
    
    if (!response.ok) {
      throw new Error('网络响应错误')
    }
    
    const data = await response.json()
    if (data.success) {
      // 重新加载用户列表
      await loadUsers()
    } else {
      alert(data.message)
    }
  } catch (error) {
    alert(`删除用户失败: ${error.message}`)
  }
}

// 组件挂载时加载用户列表
onMounted(() => {
  loadUsers()
})
</script>

<style scoped>
.app {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

.add-user-form {
  margin-bottom: 30px;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.add-user-form input {
  margin-right: 10px;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 3px;
}

.add-user-form button {
  padding: 8px 15px;
  background-color: #4CAF50;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
}

.add-user-form button:hover {
  background-color: #45a049;
}

.user-list {
  margin-bottom: 30px;
}

.user-list button {
  margin-bottom: 10px;
  padding: 8px 15px;
  background-color: #2196F3;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
}

.user-list button:hover {
  background-color: #0b7dda;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background-color: #f2f2f2;
}

.delete-btn {
  padding: 5px 10px;
  background-color: #f44336;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
}

.delete-btn:hover {
  background-color: #da190b;
}

.system-test {
  margin-top: 30px;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.result {
  margin-top: 10px;
  padding: 10px;
  background-color: #f9f9f9;
  border-radius: 3px;
}
</style>
