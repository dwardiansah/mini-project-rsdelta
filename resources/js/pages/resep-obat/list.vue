<script setup>
import { useApi } from '@/composables/useApi'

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
    key: 'id',
  },
  {
    title: 'Status',
    key: 'status',
  },
  {
    title: 'Tanggal',
    key: 'pemeriksaan.waktu_pemeriksaan',
  },
  {
    title: 'Nama',
    key: 'pemeriksaan.nama',
  },
  {
    title: 'Alamat',
    key: 'pemeriksaan.alamat',
  },
  {
    title: 'Apoteker',
    key: 'apoteker.nama',
  },
]

const {
  data: resultData,
  execute: fetchData,
} = await useApi(createUrl('/v1/resep', {
  query: {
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
</script>

<template>
  <VRow>
    <VCol cols="12">
        <h4 class="text-h4 mb-1">
            Resep Obat
        </h4>
    </VCol>
    <VCol cols="12">
      <VCard class="mb-6">
        
        <VCardText class="d-flex flex-wrap gap-4 align-center">
          
          <div class="d-flex align-center gap-4 flex-wrap">
            <!-- 👉 Search  -->
            <div class="resep-search-filter">
              <VTextField
                v-model="searchQuery"
                placeholder="Search Nama"
                density="compact"
              />
            </div>
            
          </div>
        </VCardText>

        <!-- SECTION datatable -->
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
                  :to="{ name: 'resep-obat-id', params: { id: item.id } }"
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
          <template #item.pemeriksaan.waktu_pemeriksaan="{ item }">
            <div class="d-flex align-center">
              <div class="d-flex flex-column">
                <span class="text-sm text-medium-emphasis">{{ new Date(item.pemeriksaan.waktu_pemeriksaan).toLocaleString('id-ID') }}</span>
              </div>
            </div>
          </template>
          <template #item.status="{ item }">
            <VChip v-if="item.status === 'pending'"
              color="secondary"
              variant="elevated"
            >
            {{ item.status }}
            </VChip>
            <VChip v-if="item.status === 'proses'"
              color="warning"
              variant="elevated"
            >
            {{ item.status }}
            </VChip>
            <VChip v-if="item.status === 'served'"
              color="success"
              variant="elevated"
            >
            {{ item.status }}
            </VChip>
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
              :to="{ name: 'resep-obat-id', params: { id: item.id } }"
            >
              <VIcon icon="ri-list-check" />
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
        <!-- SECTION -->
      </VCard>
    </VCol>

  </VRow>
</template>

<style lang="scss" scoped>
.resep-search-filter {
  inline-size: 15.625rem;
}
</style>
