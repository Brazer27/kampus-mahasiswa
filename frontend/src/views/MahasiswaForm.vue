<template>
  <div class="container">
    <div class="form-header">
      <h1>{{ isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</h1>
      <router-link to="/mahasiswa" class="btn btn-secondary">
        ← Kembali
      </router-link>
    </div>

    <div class="form-container">
      <form @submit.prevent="handleSubmit">
        <!-- NIM -->
        <div class="form-group">
          <label for="nim">NIM <span class="required">*</span></label>
          <input
            id="nim"
            v-model="form.nim"
            type="text"
            placeholder="Contoh: NIM001234"
            :class="{'error': errors.nim}"
            :disabled="isEdit"
          />
          <span v-if="errors.nim" class="error-message">{{ errors.nim }}</span>
        </div>

        <!-- Nama -->
        <div class="form-group">
          <label for="nama">Nama Lengkap <span class="required">*</span></label>
          <input
            id="nama"
            v-model="form.nama"
            type="text"
            placeholder="Contoh: John Doe"
            :class="{'error': errors.nama}"
          />
          <span v-if="errors.nama" class="error-message">{{ errors.nama }}</span>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email">Email <span class="required">*</span></label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            placeholder="Contoh: john@kampus.ac.id"
            :class="{'error': errors.email}"
          />
          <span v-if="errors.email" class="error-message">{{ errors.email }}</span>
        </div>

        <!-- Prodi -->
        <div class="form-group">
          <label for="prodi">Program Studi <span class="required">*</span></label>
          <select
            id="prodi"
            v-model="form.prodi"
            :class="{'error': errors.prodi}"
          >
            <option value="">-- Pilih Prodi --</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Elektro">Teknik Elektro</option>
            <option value="Teknik Mesin">Teknik Mesin</option>
          </select>
          <span v-if="errors.prodi" class="error-message">{{ errors.prodi }}</span>
        </div>

        <!-- Angkatan -->
        <div class="form-group">
          <label for="angkatan">Angkatan <span class="required">*</span></label>
          <select
            id="angkatan"
            v-model="form.angkatan"
            :class="{'error': errors.angkatan}"
          >
            <option value="">-- Pilih Angkatan --</option>
            <option v-for="year in angkatanOptions" :key="year" :value="year">
              {{ year }}
            </option>
          </select>
          <span v-if="errors.angkatan" class="error-message">{{ errors.angkatan }}</span>
        </div>

        <!-- Status -->
        <div class="form-group">
          <label for="status">Status <span class="required">*</span></label>
          <select
            id="status"
            v-model="form.status"
            :class="{'error': errors.status}"
          >
            <option value="">-- Pilih Status --</option>
            <option value="aktif">Aktif</option>
            <option value="cuti">Cuti</option>
            <option value="lulus">Lulus</option>
            <option value="dropout">Dropout</option>
          </select>
          <span v-if="errors.status" class="error-message">{{ errors.status }}</span>
        </div>

        <!-- Submit Buttons -->
        <div class="form-actions">
          <button type="button" @click="$router.push('/mahasiswa')" class="btn btn-secondary">
            Batal
          </button>
          <button type="submit" :disabled="submitting" class="btn btn-primary">
            {{ submitting ? 'Menyimpan...' : (isEdit ? 'Update' : 'Simpan') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import mahasiswaService from '../services/mahasiswaService'
import Swal from 'sweetalert2'

export default {
  name: 'MahasiswaForm',
  setup() {
    const route = useRoute()
    const router = useRouter()
    
    const form = ref({
      nim: '',
      nama: '',
      email: '',
      prodi: '',
      angkatan: '',
      status: 'aktif'
    })
    
    const errors = ref({})
    const submitting = ref(false)
    const isEdit = computed(() => !!route.params.id)

    const angkatanOptions = computed(() => {
      const currentYear = new Date().getFullYear()
      const years = []
      for (let year = currentYear; year >= 2000; year--) {
        years.push(year)
      }
      return years
    })

    const validateForm = () => {
      errors.value = {}
      let isValid = true

      // Validasi NIM
      if (!form.value.nim.trim()) {
        errors.value.nim = 'NIM wajib diisi'
        isValid = false
      } else if (!/^[A-Z0-9]+$/.test(form.value.nim)) {
        errors.value.nim = 'NIM hanya boleh berisi huruf besar dan angka'
        isValid = false
      } else if (form.value.nim.length > 20) {
        errors.value.nim = 'NIM maksimal 20 karakter'
        isValid = false
      }

      // Validasi Nama
      if (!form.value.nama.trim()) {
        errors.value.nama = 'Nama wajib diisi'
        isValid = false
      } else if (form.value.nama.trim().length < 3) {
        errors.value.nama = 'Nama minimal 3 karakter'
        isValid = false
      } else if (form.value.nama.length > 100) {
        errors.value.nama = 'Nama maksimal 100 karakter'
        isValid = false
      }

      // Validasi Email
      if (!form.value.email.trim()) {
        errors.value.email = 'Email wajib diisi'
        isValid = false
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
        errors.value.email = 'Format email tidak valid'
        isValid = false
      } else if (form.value.email.length > 100) {
        errors.value.email = 'Email maksimal 100 karakter'
        isValid = false
      }

      // Validasi Prodi
      if (!form.value.prodi) {
        errors.value.prodi = 'Program studi wajib dipilih'
        isValid = false
      }

      // Validasi Angkatan
      if (!form.value.angkatan) {
        errors.value.angkatan = 'Angkatan wajib dipilih'
        isValid = false
      } else {
        const currentYear = new Date().getFullYear()
        if (form.value.angkatan < 2000 || form.value.angkatan > currentYear) {
          errors.value.angkatan = `Angkatan harus antara 2000 - ${currentYear}`
          isValid = false
        }
      }

      // Validasi Status
      if (!form.value.status) {
        errors.value.status = 'Status wajib dipilih'
        isValid = false
      } else if (!['aktif', 'cuti', 'lulus', 'dropout'].includes(form.value.status)) {
        errors.value.status = 'Status tidak valid'
        isValid = false
      }

      return isValid
    }

    const fetchMahasiswa = async () => {
      try {
        const response = await mahasiswaService.getById(route.params.id)
        
        if (response.success) {
          form.value = {
            nim: response.data.nim,
            nama: response.data.nama,
            email: response.data.email,
            prodi: response.data.prodi,
            angkatan: response.data.angkatan,
            status: response.data.status
          }
        } else {
          throw new Error(response.message || 'Gagal mengambil data')
        }
      } catch (err) {
        console.error('Error:', err)
        
        await Swal.fire({
          icon: 'error',
          title: 'Error',
          text: err.response?.data?.message || 'Mahasiswa tidak ditemukan'
        })
        
        router.push('/mahasiswa')
      }
    }

    const handleSubmit = async () => {
      // Validasi client-side
      if (!validateForm()) {
        Swal.fire({
          icon: 'warning',
          title: 'Validasi Gagal',
          text: 'Mohon periksa kembali form yang Anda isi'
        })
        return
      }

      submitting.value = true
      errors.value = {}

      try {
        let response
        
        if (isEdit.value) {
          response = await mahasiswaService.update(route.params.id, form.value)
        } else {
          response = await mahasiswaService.create(form.value)
        }

        if (response.success) {
          await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: `Mahasiswa berhasil ${isEdit.value ? 'diperbarui' : 'ditambahkan'}`,
            timer: 2000,
            showConfirmButton: false
          })
          
          router.push('/mahasiswa')
        } else {
          throw new Error(response.message || 'Gagal menyimpan data')
        }
      } catch (err) {
        console.error('Error:', err)
        
        // Handle validation errors from server (422)
        if (err.response?.status === 422 && err.response?.data?.errors) {
          errors.value = {}
          const serverErrors = err.response.data.errors
          
          // Map server errors to form errors
          Object.keys(serverErrors).forEach(key => {
            if (Array.isArray(serverErrors[key])) {
              errors.value[key] = serverErrors[key][0]
            } else {
              errors.value[key] = serverErrors[key]
            }
          })
          
          Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: err.response.data.message || 'Mohon periksa kembali form yang Anda isi'
          })
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: err.response?.data?.message || 'Terjadi kesalahan saat menyimpan data'
          })
        }
      } finally {
        submitting.value = false
      }
    }

    onMounted(() => {
      if (isEdit.value) {
        fetchMahasiswa()
      }
    })

    return {
      form,
      errors,
      submitting,
      isEdit,
      angkatanOptions,
      handleSubmit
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

.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.form-header h1 {
  margin: 0;
  color: #333;
}

.form-container {
  background: white;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
  font-size: 14px;
}

.required {
  color: #dc3545;
}

.form-group input,
.form-group select {
  width: 100%;
  padding: 10px 15px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 14px;
  transition: border-color 0.3s;
  box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
  outline: none;
  border-color: #007bff;
}

.form-group input.error,
.form-group select.error {
  border-color: #dc3545;
}

.form-group input:disabled {
  background: #e9ecef;
  cursor: not-allowed;
}

.error-message {
  display: block;
  color: #dc3545;
  font-size: 12px;
  margin-top: 5px;
}

.form-actions {
  display: flex;
  gap: 10px;
  justify-content: flex-end;
  margin-top: 30px;
  padding-top: 20px;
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

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #0056b3;
}

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
}
</style>