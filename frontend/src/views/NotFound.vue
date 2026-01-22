<template>
  <div class="not-found">
    <h1>404</h1>
    <p>Halaman tidak ditemukan</p>
    <router-link to="/mahasiswa" class="btn">Kembali ke Beranda</router-link>
  </div>
</template>

<script>
export default {
  name: 'NotFound'
}
</script>

<style scoped>
.not-found {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  text-align: center;
  padding: 20px;
}

.not-found h1 {
  font-size: 120px;
  margin: 0;
  color: #667eea;
}

.not-found p {
  font-size: 24px;
  color: #666;
  margin: 20px 0 40px;
}

.btn {
  padding: 12px 30px;
  background: #007bff;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  transition: background 0.3s;
}

.btn:hover {
  background: #0056b3;
}
</style>