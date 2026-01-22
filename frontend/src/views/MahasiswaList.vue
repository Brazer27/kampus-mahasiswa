<template>
  <div class="container">
    <div class="header">
      <h1>Manajemen Data Mahasiswa</h1>
      <router-link to="/mahasiswa/create" class="btn btn-primary">
        + Tambah Mahasiswa
      </router-link>
    </div>

    <!-- Filters -->
    <div class="filters">
      <input
        v-model="filters.search"
        @input="debouncedSearch"
        type="text"
        placeholder="Cari NIM, Nama, atau Email..."
        class="search-input"
      />

      <select v-model="filters.prodi" @change="applyFilters" class="filter-select">
        <option value="">Semua Prodi</option>
        <option value="Teknik Informatika">Teknik Informatika</option>
        <option value="Sistem Informasi">Sistem Informasi</option>
        <option value="Teknik Elektro">Teknik Elektro</option>
        <option value="Teknik Mesin">Teknik Mesin</option>
      </select>

      <select v-model="filters.status" @change="applyFilters" class="filter-select">
        <option value="">Semua Status</option>
        <option value="aktif">Aktif</option>
        <option value="cuti">Cuti</option>
        <option value="lulus">Lulus</option>
        <option value="dropout">Dropout</option>
      </select>

      <select v-model="filters.angkatan" @change="applyFilters" class="filter-select">
        <option value="">Semua Angkatan</option>
        <option v-for="year in angkatanOptions" :key="year" :value="year">
          {{ year }}
        </option>
      </select>

      <button @click="resetFilters" class="btn btn-secondary">Reset Filter</button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="loading">Memuat data...</div>

    <!-- Error -->
    <div v-if="error" class="error-message">{{ error }}</div>

    <!-- Table -->
    <div v-if="!loading && !error" class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th @click="sort('nim')" class="sortable">
              NIM
              <span v-if="sortBy === 'nim'">{{ sortDir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sort('nama')" class="sortable">
              Nama
              <span v-if="sortBy === 'nama'">{{ sortDir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sort('email')" class="sortable">
              Email
              <span v-if="sortBy === 'email'">{{ sortDir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sort('prodi')" class="sortable">
              Prodi
              <span v-if="sortBy === 'prodi'">{{ sortDir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sort('angkatan')" class="sortable">
              Angkatan
              <span v-if="sortBy === 'angkatan'">{{ sortDir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th @click="sort('status')" class="sortable">
              Status
              <span v-if="sortBy === 'status'">{{ sortDir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="mahasiswas.length === 0">
            <td colspan="7" class="text-center">Tidak ada data</td>
          </tr>
          <tr v-for="mahasiswa in mahasiswas" :key="mahasiswa.id">
            <td>{{ mahasiswa.nim }}</td>
            <td>{{ mahasiswa.nama }}</td>
            <td>{{ mahasiswa.email }}</td>
            <td>{{ mahasiswa.prodi }}</td>
            <td>{{ mahasiswa.angkatan }}</td>
            <td>
              <span :class="`badge badge-${getStatusClass(mahasiswa.status)}`">
                {{ mahasiswa.status }}
              </span>
            </td>
            <td class="actions">
              <router-link 
                :to="`/mahasiswa/${mahasiswa.id}`" 
                class="btn btn-sm btn-info"
                title="Detail"
              >
                👁️
              </router-link>
              <router-link 
                :to="`/mahasiswa/${mahasiswa.id}/edit`" 
                class="btn btn-sm btn-warning"
                title="Edit"
              >
                ✏️
              </router-link>
              <button 
                @click="confirmDelete(mahasiswa)" 
                class="btn btn-sm btn-danger"
                title="Hapus"
              >
                🗑️
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="meta" class="pagination">
        <div class="pagination-info">
          Menampilkan {{ meta.from || 0 }} - {{ meta.to || 0 }} dari {{ meta.total || 0 }} data
        </div>
        <div class="pagination-buttons">
          <button 
            @click="goToPage(1)" 
            :disabled="meta.current_page === 1"
            class="btn btn-sm"
          >
            ⏮️ First
          </button>
          <button 
            @click="goToPage(meta.current_page - 1)" 
            :disabled="meta.current_page === 1"
            class="btn btn-sm"
          >
            ◀️ Prev
          </button>
          <span class="page-info">
            Halaman {{ meta.current_page }} dari {{ meta.last_page }}
          </span>
          <button 
            @click="goToPage(meta.current_page + 1)" 
            :disabled="meta.current_page === meta.last_page"
            class="btn btn-sm"
          >
            Next ▶️
          </button>
          <button 
            @click="goToPage(meta.last_page)" 
            :disabled="meta.current_page === meta.last_page"
            class="btn btn-sm"
          >
            Last ⏭️
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import mahasiswaService from '../services/mahasiswaService'
import Swal from 'sweetalert2'

export default {
  name: 'MahasiswaList',
  setup() {
    const mahasiswas = ref([])
    const loading = ref(false)
    const error = ref(null)
    const meta = ref(null)
    
    const filters = ref({
      search: '',
      prodi: '',
      status: '',
      angkatan: ''
    })
    
    const sortBy = ref('created_at')
    const sortDir = ref('desc')
    const currentPage = ref(1)
    const perPage = ref(10)

    let searchTimeout = null

    const angkatanOptions = computed(() => {
      const currentYear = new Date().getFullYear()
      const years = []
      for (let year = currentYear; year >= 2000; year--) {
        years.push(year)
      }
      return years
    })

    const fetchMahasiswas = async () => {
      loading.value = true
      error.value = null
      
      try {
        const params = {
          page: currentPage.value,
          per_page: perPage.value,
          sortBy: sortBy.value,
          sortDir: sortDir.value
        }

        if (filters.value.search) params.q = filters.value.search
        if (filters.value.prodi) params.prodi = filters.value.prodi
        if (filters.value.status) params.status = filters.value.status
        if (filters.value.angkatan) params.angkatan = filters.value.angkatan

        const response = await mahasiswaService.getAll(params)
        
        if (response.success) {
          mahasiswas.value = response.data
          meta.value = response.meta
        } else {
          throw new Error(response.message || 'Gagal mengambil data')
        }
      } catch (err) {
        console.error('Error:', err)
        error.value = err.response?.data?.message || 'Terjadi kesalahan saat mengambil data'
        
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: error.value
        })
      } finally {
        loading.value = false
      }
    }

    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        currentPage.value = 1
        fetchMahasiswas()
      }, 500)
    }

    const applyFilters = () => {
      currentPage.value = 1
      fetchMahasiswas()
    }

    const resetFilters = () => {
      filters.value = {
        search: '',
        prodi: '',
        status: '',
        angkatan: ''
      }
      currentPage.value = 1
      fetchMahasiswas()
    }

    const sort = (column) => {
      if (sortBy.value === column) {
        sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
      } else {
        sortBy.value = column
        sortDir.value = 'asc'
      }
      fetchMahasiswas()
    }

    const goToPage = (page) => {
      if (page >= 1 && page <= meta.value.last_page) {
        currentPage.value = page
        fetchMahasiswas()
      }
    }

    const confirmDelete = async (mahasiswa) => {
      const result = await Swal.fire({
        title: 'Konfirmasi Hapus',
        html: `Apakah Anda yakin ingin menghapus mahasiswa:<br><strong>${mahasiswa.nama}</strong> (${mahasiswa.nim})?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      })

      if (result.isConfirmed) {
        await deleteMahasiswa(mahasiswa.id)
      }
    }

    const deleteMahasiswa = async (id) => {
      try {
        const response = await mahasiswaService.delete(id)
        
        if (response.success) {
          await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Mahasiswa berhasil dihapus',
            timer: 2000,
            showConfirmButton: false
          })
          
          fetchMahasiswas()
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

    const getStatusClass = (status) => {
      const classes = {
        'aktif': 'success',
        'cuti': 'warning',
        'lulus': 'info',
        'dropout': 'danger'
      }
      return classes[status] || 'secondary'
    }

    onMounted(() => {
      fetchMahasiswas()
    })

    return {
      mahasiswas,
      loading,
      error,
      meta,
      filters,
      sortBy,
      sortDir,
      angkatanOptions,
      debouncedSearch,
      applyFilters,
      resetFilters,
      sort,
      goToPage,
      confirmDelete,
      getStatusClass
    }
  }
}
</script>

<style scoped>
.container {
  max-width: 1400px;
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

.filters {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.search-input {
  flex: 1;
  min-width: 250px;
  padding: 10px 15px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 14px;
}

.filter-select {
  padding: 10px 15px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 14px;
  background: white;
  cursor: pointer;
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

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-primary:hover {
  background: #0056b3;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
}

.btn-sm {
  padding: 5px 10px;
  font-size: 12px;
  margin: 0 2px;
}

.btn-info {
  background: #17a2b8;
  color: white;
}

.btn-warning {
  background: #ffc107;
  color: #000;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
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

.table-container {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  overflow: hidden;
}

.table {
  width: 100%;
  border-collapse: collapse;
}

.table thead {
  background: #f8f9fa;
}

.table th {
  padding: 15px;
  text-align: left;
  font-weight: 600;
  color: #333;
  border-bottom: 2px solid #dee2e6;
}

.table th.sortable {
  cursor: pointer;
  user-select: none;
}

.table th.sortable:hover {
  background: #e9ecef;
}

.table td {
  padding: 12px 15px;
  border-bottom: 1px solid #dee2e6;
}

.table tbody tr:hover {
  background: #f8f9fa;
}

.text-center {
  text-align: center;
}

.badge {
  padding: 4px 8px;
  border-radius: 3px;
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

.actions {
  white-space: nowrap;
}

.pagination {
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-top: 1px solid #dee2e6;
}

.pagination-info {
  color: #666;
  font-size: 14px;
}

.pagination-buttons {
  display: flex;
  gap: 5px;
  align-items: center;
}

.page-info {
  margin: 0 10px;
  font-size: 14px;
  color: #333;
}
</style>