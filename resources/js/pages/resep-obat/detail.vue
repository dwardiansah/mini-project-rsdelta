<script setup>
import { useApi } from '@/composables/useApi'; // Ganti sesuai API kamu
import { $fetch } from 'ofetch';
import { onMounted, reactive, ref, toRaw } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const userRawData = localStorage.getItem('userData')
const userData = JSON.parse(userRawData)
const apoteker_id = ref(0)
const dokter_id = ref(0)
if(userData) {
  if(userData.role == 'apoteker')
    apoteker_id.value = userData.id

  if(userData.role == 'dokter')
    dokter_id.value = userData.id
}

const route = useRoute()
const router = useRouter()

const resepId = route.params.id
const pemeriksaanDate = ref('')
const isEdit = !!route.params.id

const form = reactive({
  apoteker_id: apoteker_id.value,
  pemeriksaan_id: null,
  status: null,
})

const fetchFormData = async () => {
  if (isEdit) {
    const res = await useApi(`/v1/resep/${route.params.id}`)
    Object.assign(form, res.data.value.result)
    
    if (res.data.value.result.pemeriksaan) {
      pemeriksaanDate.value = new Date(res.data.value.result.pemeriksaan.waktu_pemeriksaan)
    }

  }
}

const handleSubmit = async () => {
  const url = isEdit
    ? `/v1/resep/${route.params.id}`
    : `/v1/resep`
  
  const formData = new FormData()

  if (isEdit) {
    formData.append('_method', 'PUT')
  }

  // Kirim data sebagai FormData karena ada file
  for (const key in form) {
    if (form[key] !== null && form[key] !== undefined) {
      formData.append(key, form[key])
    }
  }

  try {
    await useApi(url, {
      method: 'POST',
      body: formData,
    })
    router.push({ name: 'resep-obat-list' }) // Ganti sesuai rute kamu
  } catch (err) {
    console.error('Gagal simpan:', err)
  }
}


const apoteker = ref([])
const loadingApoteker = ref(false)
const fetchApoteker = async () => {
  try {
    loadingApoteker.value = true
    const response = await useApi('/v1/apoteker-list')
    apoteker.value = response.data.value
  } catch (error) {
    console.error('Gagal mengambil data:', error)
  } finally {
    loadingApoteker.value = false
  }
}

const pemeriksaan = ref([])
const loadingPemeriksaan = ref(false)
const fetchPemeriksaan = async () => {
  try {
    loadingPemeriksaan.value = true
    const response = await useApi('/v1/pemeriksaan-list')
    pemeriksaan.value = response.data.value
  } catch (error) {
    console.error('Gagal mengambil data:', error)
  } finally {
    loadingPemeriksaan.value = false
  }
}

const searchQuery = ref('')

// Data table options
const itemsPerPage = ref(10)
const page = ref(1)
const sortBy = ref()
const orderBy = ref()
const selectedRows = ref([])

const updateOptions = options => {
  page.value = options.page
  sortBy.value = options.sortBy[0]?.key
  orderBy.value = options.sortBy[0]?.order
}

// Headers
const headers = [
  {
    title: 'Actions',
    key: 'actions',
    sortable: false,
  },
  {
    title: 'ID',
    key: 'medicine_id',
  },
  {
    title: 'Nama Obat',
    key: 'nama_obat',
  },
  {
    title: 'Harga Satuan',
    key: 'harga_satuan',
  },
  {
    title: 'Jumlah',
    key: 'jumlah',
  },
]

const {
  data: resultData,
  execute: fetchData,
} = await useApi(createUrl('/v1/resep-obat', {
  query: {
    resep_id: route.params.id,
    q: searchQuery,
    itemsPerPage,
    page,
    sortBy,
    orderBy,
  },
}))

const listData = computed(() => resultData.value.result)
const totalData = computed(() => resultData.value.totalData)

const deleteListData = async id => {
  const confirm = window.confirm('Are you sure you want to delete this item?')
  if (!confirm) return

  try {
    await useApi(`/v1/resep/${id}`, { method: 'DELETE' })

    const index = selectedRows.value.findIndex(row => row === id)
    if (index !== -1)
      selectedRows.value.splice(index, 1)

    fetchData()
  } catch (err) {
    console.error('Failed to delete:', err)
  }
}

const dialogVisible = ref(false)
const editDialog = ref(false)

const defaultItem = ref({
  responsiveId: '',
  id: -1,
  medicine_id: '',
  nama_obat: '',
  harga_satuan: 0,
  jumlah: 0,
  resep_id: parseInt(route.params.id) || 0,
})

const editedItem = ref({ ...defaultItem.value })
const editedIndex = ref(-1)

// const obatList = ref([])
const showSuccess = ref(false)
const isSaving = ref(false)

const openAdd = () => {
  editedIndex.value = -1
  editedItem.value = { ...defaultItem, resep_id: parseInt(route.params.id) }
  dialogVisible.value = true
}
const openEdit = (item) => {
  editedIndex.value = listData.value.indexOf(item)
  editedItem.value = { ...item, resep_id: parseInt(route.params.id) }
  dialogVisible.value = true
}

const close = () => {
  dialogVisible.value = false
  editedIndex.value = -1
  editedItem.value = { ...defaultItem }
}

const medicineOptions = ref([])
const accessTokenServer = localStorage.getItem('accessTokenServer')
      
async function fetchMedicines() {
  try {
    const res = await $fetch('http://recruitment.rsdeltasurya.com/api/v1/medicines', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${accessTokenServer}`,
      },
    })
    
    medicineOptions.value = res.medicines ?? res
  } catch (error) {
    console.error('Gagal load list obat:', error)
  }
}

watch(
  () => editedItem.value?.medicine_id,
  async (newMedicineId) => {
    
    if (!newMedicineId) {
      editedItem.value.harga_satuan = 0
      return
    }
    const selected = medicineOptions.value.find(
      (item) => item.id === newMedicineId
    )
    editedItem.value.nama_obat = selected ? selected.name : ''
    editedItem.value.harga_satuan = 0

    try {
      const res = await $fetch(`http://recruitment.rsdeltasurya.com/api/v1/medicines/${newMedicineId}/prices`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${accessTokenServer}`,
        }
       })
      const medicineData = res.medicine ?? res
      function dateOnly(d) {
        return new Date(d.getFullYear(), d.getMonth(), d.getDate());
      }

      medicineData.prices.forEach((item) => {
        
        const startDate = new Date(item.start_date.value)
        const endDate = new Date(item.end_date.value)

        const pemeriksaanDateOnly = dateOnly(pemeriksaanDate.value);
        const startDateOnly = dateOnly(startDate);
        const endDateOnly = dateOnly(endDate);
        if (pemeriksaanDateOnly >= startDateOnly && pemeriksaanDateOnly <= endDateOnly) {
          editedItem.value.harga_satuan = item.unit_price;
        }
      });

    } catch (error) {
      console.error('Gagal ambil data obat:', error)
      editedItem.value.harga_satuan = 0
    }
  }
)
const save = async () => {
  isSaving.value = true
  try {
    const payload = toRaw(editedItem.value)
    if (editedIndex.value === -1) {
      const response = await useApi('/v1/resep-obat', {
        method: 'POST',
        body: JSON.stringify(payload),
      })
      
      listData.value.push(response.data.value.result ?? response)
      showSuccess.value = true
    } else {
      const id = editedItem.value.id
      payload._method = 'PUT'
      const response = await useApi(`/v1/resep-obat/${id}`, {
        method: 'POST',
        body: JSON.stringify(payload),
      })
      Object.assign(listData.value[editedIndex.value], response.data.value.result ?? response)

      showSuccess.value = true
    }

    close()
  } catch (error) {
    console.error('Gagal simpan data:', error)
  } finally {
    isSaving.value = false
  }
}

onMounted(() => {
  fetchFormData()
  fetchPemeriksaan()
  fetchApoteker()

  fetchData()
  fetchMedicines()
})

watchEffect(() => {
  if (resepId) {
    editedItem.value.resep_id = Number(resepId)
  }
})
</script>

<template>
  <VRow>
    <VCol cols="12">
        <h4 class="text-h4 mb-1">
            Resep Obat
        </h4>
    </VCol>
    <VCol cols="12">
      <VCard>
        <VCardTitle class="mb-8">
          {{ isEdit ? 'Detail Resep' : 'Tambah Resep' }}
        </VCardTitle>

        <VCardText>
          <VForm @submit.prevent="handleSubmit">
            <VRow>
              <VCol cols="12" md="6">
                <VAutocomplete
                  v-model="form.pemeriksaan_id"
                  label="Pemeriksaan"
                  placeholder="Pilih Pemeriksaan"
                  :items="pemeriksaan"
                  item-title="nama"
                  item-value="id"
                  clearable
                  clear-icon="ri-close-line"
                  required
                />
              </VCol>
              <VCol cols="12" md="6">
                <VAutocomplete
                  v-model="form.apoteker_id"
                  label="Apoteker"
                  placeholder="Pilih Apoteker"
                  :items="apoteker"
                  item-title="name"
                  item-value="id"
                  clearable
                  clear-icon="ri-close-line"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="8">
                <VSelect
                  :items="['pending', 'proses', 'served']"
                  label="Status"
                  placeholder="Pilih Status"
                  v-model="form.status"
                  clearable
                  clear-icon="ri-close-line"
                />
              </VCol>
            </VRow>
              
            <VRow>
              <VCol cols="12" class="d-flex justify-end mt-4">
                <VBtn type="submit" color="primary">
                  Simpan
                </VBtn>
              </VCol>
            </VRow>
          </VForm>

          <VRow>
            <VCol cols="12" class="mt-8">
              <VCardText class="d-flex flex-wrap gap-4 align-center">
          <VBtn
            color="primary"
            prepend-icon="ri-add-line"
            @click="openAdd"
          >
            Add Obat
          </VBtn>
          
          <VSpacer />
          <div class="d-flex align-center gap-4 flex-wrap">
            <!-- 👉 Search  -->
            <div class="resep-obat-search-filter">
              <VTextField
                v-model="searchQuery"
                placeholder="Search Obat"
                density="compact"
              />
            </div>
            
          </div>
        </VCardText>
              <VDataTableServer
                v-model:model-value="selectedRows"
                v-model:items-per-page="itemsPerPage"
                v-model:page="page"
                :items="listData"
                item-value="id"
                :items-length="totalData"
                :headers="headers"
                show-select
                class="text-no-wrap rounded-0"
                @update:options="updateOptions"
              >
                <!-- User -->
                <template #item.id="{ item }">
                  <div class="d-flex align-center">
                    <div class="d-flex flex-column">
                      <RouterLink
                        @click="openEdit(item)"
                        class="text-link text-base font-weight-medium"
                      >
                        {{ item.id }}
                      </RouterLink>
                    </div>
                  </div>
                </template>
                <template #item.nama="{ item }">
                  <div class="d-flex align-center">
                    <div class="d-flex flex-column">
                      <span class="text-sm text-medium-emphasis">{{ item.nama }}</span>
                    </div>
                  </div>
                </template>
                <template #item.waktu_pemeriksaan="{ item }">
                  <div class="d-flex align-center">
                    <div class="d-flex flex-column">
                      <span class="text-sm text-medium-emphasis">{{ new Date(item.waktu_pemeriksaan).toLocaleString('id-ID') }}</span>
                    </div>
                  </div>
                </template>
                <!-- Actions -->
                <template #item.actions="{ item }">
                  <IconBtn
                    size="small"
                    @click="deleteListData(item.id)"
                  >
                    <VIcon icon="ri-delete-bin-7-line" />
                  </IconBtn>
                  <IconBtn
                    size="small"
                    @click="openEdit(item)"
                  >
                    <VIcon icon="ri-edit-box-line" />
                  </IconBtn>
                </template>

                <!-- Pagination -->
                <template #bottom>
                  <VDivider />

                  <div class="d-flex justify-end flex-wrap gap-x-6 px-2 py-1">
                    <div class="d-flex align-center gap-x-2 text-medium-emphasis text-base">
                      Rows Per Page:
                      <VSelect
                        v-model="itemsPerPage"
                        class="per-page-select"
                        variant="plain"
                        :items="[10, 20, 25, 50, 100]"
                      />
                    </div>

                    <p class="d-flex align-center text-base text-high-emphasis me-2 mb-0">
                      {{ paginationMeta({ page, itemsPerPage }, totalData) }}
                    </p>

                    <div class="d-flex gap-x-2 align-center me-2">
                      <VBtn
                        class="flip-in-rtl"
                        icon="ri-arrow-left-s-line"
                        variant="text"
                        density="comfortable"
                        color="high-emphasis"
                        :disabled="page <= 1"
                        @click="page <= 1 ? page = 1 : page--"
                      />

                      <VBtn
                        class="flip-in-rtl"
                        icon="ri-arrow-right-s-line"
                        density="comfortable"
                        variant="text"
                        color="high-emphasis"
                        :disabled="page >= Math.ceil(totalData / itemsPerPage)"
                        @click="page >= Math.ceil(totalData / itemsPerPage) ? page = Math.ceil(totalData / itemsPerPage) : page++ "
                      />
                    </div>
                  </div>
                </template>
              </VDataTableServer>
            </VCol> 
          </VRow>
        </VCardText>

        
      </VCard>
    </VCol>
    </VRow>


<VDialog v-model="dialogVisible" persistent max-width="500">
    <VCard>
      <VCardTitle>
        {{ editedIndex > -1 ? 'Edit Obat' : 'Tambah Obat' }}
      </VCardTitle>

      <VCardText>
         <VRow>
          <VCol cols="12">
            <input type="hidden" v-model="editedItem.resep_id">
            <VAutocomplete
              v-model="editedItem.medicine_id"
              label="Obat"
              :items="medicineOptions"
              item-title="name"
              item-value="id"
              required
              clearable
            />
        </VCol>
        <VCol cols="12">
        <VTextField
          v-model="editedItem.nama_obat"
          label="Nama Obat"
          readonly=""
        />
        </VCol>
        <VCol cols="12">
        <VTextField
          v-model="editedItem.harga_satuan"
          label="Harga Satuan"
          type="number"
          readonly=""
        />
        </VCol>
        <VCol cols="12">
        <VTextField
          v-model="editedItem.jumlah"
          label="Jumlah"
          type="number"
          required
        />
        </VCol>
        </VRow>
      </VCardText>

      <VCardActions>
        <VSpacer />
        <input type="hidden" v-model="editedItem.resep_id">
        <VBtn color="primary" @click="save">Simpan</VBtn>
        <VBtn text @click="close">Batal</VBtn>
      </VCardActions>
    </VCard>
  </VDialog>

</template>
<style lang="scss" scoped>
.resep-obat-search-filter {
  inline-size: 15.625rem;
}
</style>
