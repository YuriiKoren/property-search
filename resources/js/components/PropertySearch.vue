<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Property Search</h1>
        <p class="text-lg text-gray-600">Find your perfect property with our advanced search</p>
      </div>

      <!-- Search Form -->
      <el-card class="mb-8" shadow="hover">
        <template #header>
          <div class="flex items-center">
            <span class="text-lg font-semibold">🔍 Search Properties</span>
          </div>
        </template>
        
        <el-form :model="searchForm" label-width="120px" class="search-form">
          <el-row :gutter="20">
            <el-col :span="12">
              <el-form-item label="Property Name">
                <el-input
                  v-model="searchForm.name"
                  placeholder="Enter property name"
                  clearable
                />
              </el-form-item>
            </el-col>
            <el-col :span="6">
              <el-form-item label="Bedrooms">
                <el-input
                  v-model="searchForm.bedrooms"
                  type="number"
                  placeholder="Any"
                  clearable
                  :min="1"
                  :max="10"
                />
              </el-form-item>
            </el-col>
            <el-col :span="6">
              <el-form-item label="Bathrooms">
                <el-input
                  v-model="searchForm.bathrooms"
                  type="number"
                  placeholder="Any"
                  clearable
                  :min="1"
                  :max="10"
                />
              </el-form-item>
            </el-col>
          </el-row>
          
          <el-row :gutter="20">
            <el-col :span="6">
              <el-form-item label="Storeys">
                <el-input
                  v-model="searchForm.storeys"
                  type="number"
                  placeholder="Any"
                  clearable
                  :min="1"
                  :max="10"
                />
              </el-form-item>
            </el-col>
            <el-col :span="6">
              <el-form-item label="Garages">
                <el-input
                  v-model="searchForm.garages"
                  type="number"
                  placeholder="Any"
                  clearable
                  :min="0"
                  :max="10"
                />
              </el-form-item>
            </el-col>
            <el-col :span="6">
              <el-form-item label="Min Price">
                <el-input-number
                  v-model="searchForm.price_min"
                  :min="0"
                  :max="1000000"
                  placeholder="Min price"
                  controls-position="right"
                />
              </el-form-item>
            </el-col>
            <el-col :span="6">
              <el-form-item label="Max Price">
                <el-input-number
                  v-model="searchForm.price_max"
                  :min="0"
                  :max="1000000"
                  placeholder="Max price"
                  controls-position="right"
                />
              </el-form-item>
            </el-col>
          </el-row>
          
          <el-form-item>
            <el-button type="primary" @click="searchProperties" :loading="loading">
              🔍 Search Properties
            </el-button>
            <el-button @click="clearForm">Clear</el-button>
          </el-form-item>
        </el-form>
      </el-card>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8">
        <div class="animate-spin text-4xl text-blue-500 mb-4">⏳</div>
        <p class="mt-4 text-gray-600">Searching properties...</p>
      </div>

      <!-- Results -->
      <div v-else-if="properties.length > 0">
        <el-card shadow="hover">
          <template #header>
            <div class="flex items-center justify-between">
              <span class="text-lg font-semibold">Search Results</span>
              <el-tag type="info">{{ properties.length }} properties found</el-tag>
            </div>
          </template>
          
          <el-table :data="properties" stripe style="width: 100%">
            <el-table-column prop="name" label="Property Name" width="200" />
            <el-table-column prop="price" label="Price" width="120">
              <template #default="scope">
                <span class="font-semibold text-green-600">
                  ${{ scope.row.price.toLocaleString() }}
                </span>
              </template>
            </el-table-column>
            <el-table-column prop="bedrooms" label="Bedrooms" width="100" align="center">
              <template #default="scope">
                <el-tag type="primary">{{ scope.row.bedrooms }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="bathrooms" label="Bathrooms" width="100" align="center">
              <template #default="scope">
                <el-tag type="success">{{ scope.row.bathrooms }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="storeys" label="Storeys" width="100" align="center">
              <template #default="scope">
                <el-tag type="warning">{{ scope.row.storeys }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="garages" label="Garages" width="100" align="center">
              <template #default="scope">
                <el-tag type="info">{{ scope.row.garages }}</el-tag>
              </template>
            </el-table-column>
          </el-table>
        </el-card>
      </div>

      <!-- No Results -->
      <div v-else-if="searched && !loading" class="text-center py-12">
        <div class="text-6xl text-gray-400 mb-4">📦</div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Properties Found</h3>
        <p class="text-gray-500">Try adjusting your search criteria to find more properties.</p>
      </div>

      <!-- Initial State -->
      <div v-else class="text-center py-12">
        <div class="text-6xl text-blue-400 mb-4">🏠</div>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">Welcome to Property Search</h3>
        <p class="text-gray-500">Use the search form above to find properties that match your criteria.</p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, reactive } from 'vue'
import { ElMessage } from 'element-plus'

export default {
  name: 'PropertySearch',
  setup() {
    const loading = ref(false)
    const searched = ref(false)
    const properties = ref([])
    
    const searchForm = reactive({
      name: '',
      bedrooms: null,
      bathrooms: null,
      storeys: null,
      garages: null,
      price_min: null,
      price_max: null
    })

    const searchProperties = async () => {
      loading.value = true
      searched.value = true
      
      try {
        // Build query parameters
        const params = new URLSearchParams()
        
        Object.keys(searchForm).forEach(key => {
          if (searchForm[key] !== null && searchForm[key] !== '') {
            params.append(key, searchForm[key])
          }
        })

        const response = await fetch(`/api/properties/search?${params.toString()}`, {
          method: 'GET',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })

        if (!response.ok) {
          throw new Error('Network response was not ok')
        }

        const data = await response.json()
        
        if (data.success) {
          properties.value = data.data
          ElMessage.success(`Found ${data.count} properties`)
        } else {
          throw new Error('Search failed')
        }
      } catch (error) {
        console.error('Search error:', error)
        ElMessage.error('Failed to search properties. Please try again.')
        properties.value = []
      } finally {
        loading.value = false
      }
    }

    const clearForm = () => {
      Object.keys(searchForm).forEach(key => {
        searchForm[key] = key.includes('price') ? null : ''
      })
      properties.value = []
      searched.value = false
    }

    return {
      loading,
      searched,
      properties,
      searchForm,
      searchProperties,
      clearForm
    }
  }
}
</script>

<style scoped>
.search-form {
  max-width: 100%;
}

.el-card {
  border-radius: 12px;
}

.el-table {
  border-radius: 8px;
  overflow: hidden;
}

.el-tag {
  border-radius: 6px;
}
</style>
