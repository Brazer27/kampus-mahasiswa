<template>
  <div class="container">
    <div class="header">
      <h1>Detail Mahasiswa</h1>
      <router-link to="/mahasiswa" class="btn btn-secondary">
        ← Kembali
      </router-link>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="loading">Memuat data...</div>

    <!-- Error -->
    <div v-if="error" class="error-message">{{ error }}</div>

    <!-- Detail Card -->
    <div v-if="!loading && !error && mahasiswa" class="detail-card">
      <div class="detail-header">
        <div class="student-info">
          <div class="avatar">
            {{ getInitials(mahasiswa.nama) }}
          </div>
          <div>
            <h2>{{ mahasiswa.nama }}</h2>
            <p class="nim">{{ mahasiswa.nim }}</p>
          </div>
        </div>
        <span :class="`badge badge-${getStatusClass(mahasiswa.status)}`">
          {{ mahasiswa.status }}
        </span>
      </div>

      <div class="detail-body">
        <div class="detail-row">
          <div class="detail-label">Email</div>
          <div class="detail-value">
            <a :href="`mailto:${mahasiswa.email}`">{{ mahasiswa.email }}</a>
          </div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Program Studi</div>
          <div class="detail-value">{{ mahasiswa.prodi }}</div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Angkatan</div>
          <div class="detail-value">{{ mahasiswa.angkatan }}</div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Status</div>
          <div class="detail-value">
            <span :class="`badge badge-${getStatusClass(mahasiswa.status)}`">
              {{ mahasiswa.status }}
            </span>
          </div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Dibuat</div>
          <div class="detail-value">{{ formatDate(mahasiswa.created_at) }}</div>
        </div>

        <div class="detail-row">
          <div class="detail-label">Terakhir Diupdate</div>
          <div class="detail-value">{{ formatDate(mahasiswa.updated_at) }}</div>
        </div>
      </div>

      <div class="detail-actions">
        <router-link 
          :to="`/mahasiswa/${mahasiswa.id}/edit`" 
          class="btn btn-warning"
        >
          ✏️ Edit
        </router-link>
        <button @click="confirmDelete" class="btn btn-danger">
          🗑️ Hapus
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import mahasiswaService from '../services/mahasiswaService'
import Swal from 'sweetalert2'

export default {
  name: 'MahasiswaDetail',
  setup() {
    const route = useRoute()
    const router = useRouter()
    
    const mahasiswa = ref(null)
    const loading = ref(false)
    const error = ref(null)

    const fetchMahasiswa = async () => {
      loading.value = true
      error.value = null
      
      try {
        const response = await mahasiswaService.getById(route.params.id)
        
        if (response.success) {
          mahasiswa.value = response.data
        } else {
          throw new Error(response.message || 'Gagal mengambil data')
        }
      } catch (err) {
        console.error('Error:', err)
        error.value = err.response?.data?.message || 'Mahasiswa tidak ditemukan'
        
        await Swal.fire({
          icon: 'error',
          title: 'Error',
          text: error.value
        })
        
        router.push('/mahasiswa')
      } finally {
        loading.value = false
      }
    }

    const getInitials = (name) => {
      if (!name) return '?'
      const parts = name.split(' ')
      if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase()
      }
      return name.substring(0, 2).toUpperCase()
    }

    const getStatusClass = (status) => {
      const classes = {
        'aktif': 'success',
        'cuti': 'warning',
        'lulus': 'info',
        'dropout': 'danger'
      }
      return classes[status] || 'secondary'
    }

    const formatDate = (dateString) => {
      if (!dateString) return '-'
      const date = new Date(dateString)
      return date.toLocaleString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }

    const confirmDelete = async () => {
      const result = await Swal.fire({
        title: 'Konfirmasi Hapus',
        html: `Apakah Anda yakin ingin menghapus mahasiswa:<br><strong>${mahasiswa.value.nama}</strong> (${mahasiswa.value.nim})?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      })

      if (result.isConfirmed) {
        await deleteMahasiswa()
      }
    }

    const deleteMahasiswa = async () => {
      try {
        const response = await mahasiswaService.delete(route.params.id)
        
        if (response.success) {
          await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Mahasiswa berhasil dihapus',
            timer: 2000,
            showConfirmButton: false
          })
          
          router.push('/mahasiswa')
        } else {
          throw new Error(response.message || 'Gagal menghapus data')
        }
      } catch (err) {
        console.error('Error:', err)
        
        Swal.fire({
          icon: 'error',
          title: 'Gagal!',
          text: err.response?.data?.message || 'Terjadi kesalahan saat menghapus data'
        })
      }
    }

    onMounted(() => {
      fetchMahasiswa()
    })

    return {
      mahasiswa,
      loading,
      error,
      getInitials,
      getStatusClass,
      formatDate,
      confirmDelete
    }
  }
}
</script>

<style scoped>
.container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.header h1 {
  margin: 0;
  color: #333;
}

.loading {
  text-align: center;
  padding: 40px;
  font-size: 18px;
  color: #666;
}

.error-message {
  background: #f8d7da;
  color: #721c24;
  padding: 15px;
  border-radius: 5px;
  margin-bottom: 20px;
}

.detail-card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  overflow: hidden;
}

.detail-header {
  padding: 30px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.student-info {
  display: flex;
  align-items: center;
  gap: 20px;
}

.avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: rgba(255,255,255,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  font-weight: bold;
  backdrop-filter: blur(10px);
}

.student-info h2 {
  margin: 0 0 5px 0;
  font-size: 24px;
}

.nim {
  margin: 0;
  opacity: 0.9;
  font-size: 14px;
}

.detail-body {
  padding: 30px;
}

.detail-row {
  display: flex;
  padding: 15px 0;
  border-bottom: 1px solid #f0f0f0;
}

.detail-row:last-child {
  border-bottom: none;
}

.detail-label {
  flex: 0 0 200px;
  font-weight: 600;
  color: #666;
}

.detail-value {
  flex: 1;
  color: #333;
}

.detail-value a {
  color: #007bff;
  text-decoration: none;
}

.detail-value a:hover {
  text-decoration: underline;
}

.detail-actions {
  padding: 20px 30px;
  background: #f8f9fa;
  display: flex;
  gap: 10px;
  justify-content: flex-end;
  border-top: 1px solid #dee2e6;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
  text-decoration: none;
  display: inline-block;
  transition: all 0.3s;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
}

.btn-warning {
  background: #ffc107;
  color: #000;
}

.btn-warning:hover {
  background: #e0a800;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn-danger:hover {
  background: #c82333;
}

.badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
}

.badge-success {
  background: #d4edda;
  color: #155724;
}

.badge-warning {
  background: #fff3cd;
  color: #856404;
}

.badge-info {
  background: #d1ecf1;
  color: #0c5460;
}

.badge-danger {
  background: #f8d7da;
  color: #721c24;
}
</style>