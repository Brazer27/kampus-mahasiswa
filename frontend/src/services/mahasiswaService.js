import api from './api'

const mahasiswaService = {
  /**
   * Get list of mahasiswa with filters
   */
  async getAll(params = {}) {
    try {
      const response = await api.get('/mahasiswa', { params })
      return response.data
    } catch (error) {
      throw error
    }
  },

  /**
   * Get single mahasiswa by ID
   */
  async getById(id) {
    try {
      const response = await api.get(`/mahasiswa/${id}`)
      return response.data
    } catch (error) {
      throw error
    }
  },

  /**
   * Create new mahasiswa
   */
  async create(data) {
    try {
      const response = await api.post('/mahasiswa', data)
      return response.data
    } catch (error) {
      throw error
    }
  },

  /**
   * Update mahasiswa
   */
  async update(id, data) {
    try {
      const response = await api.put(`/mahasiswa/${id}`, data)
      return response.data
    } catch (error) {
      throw error
    }
  },

  /**
   * Delete mahasiswa
   */
  async delete(id) {
    try {
      const response = await api.delete(`/mahasiswa/${id}`)
      return response.data
    } catch (error) {
      throw error
    }
  }
}

export default mahasiswaService