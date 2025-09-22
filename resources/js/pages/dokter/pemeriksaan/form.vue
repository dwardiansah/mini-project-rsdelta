<script setup>
import { useApi } from '@/composables/useApi'; // Ganti sesuai API kamu
import { onMounted, reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const userRawData = localStorage.getItem('userData')
const userData = JSON.parse(userRawData)
const dokter_id = ref(0)
if(userData) {
  dokter_id.value = userData.id
}
console.log(dokter_id.value)
const route = useRoute()
const router = useRouter()

const isEdit = !!route.params.id

const form = reactive({
  waktu_pemeriksaan: new Date().toISOString().slice(0, 16),
  dokter_id: dokter_id.value,
  nama: '',
  alamat: '',
  umur: null,
  tinggi_badan: null,
  berat_badan: null,
  systole: null,
  diastole: null,
  heart_rate: null,
  respiration_rate: null,
  suhu_tubuh: null,
  hasil_pemeriksaan: '',
  file: null,
})

const previewUrl = ref(null)
const previewTipe = ref(null)

const fetchData = async () => {
  if (isEdit) {
    const res = await useApi(`/v1/pemeriksaan/${route.params.id}`)
    Object.assign(form, res.data.value.result)
    
    if (res.data.value.result.berkas_pemeriksaan) {
      const filePath = res.data.value.result.berkas_pemeriksaan;
      previewUrl.value = '/storage/' + filePath;

      // Extract the file extension
      const extension = filePath.split('.').pop().toLowerCase();
      previewTipe.value = extension;
    }
  }
}
// Handle file input
function onFileChange(event) {
  const file = event.target.files[0]
  if (file) {
    form.file = file
    previewUrl.value = URL.createObjectURL(file)
  }
}


async function captureFromCamera() {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: true })
    const video = document.createElement('video')
    video.srcObject = stream
    await video.play()

    // Buat canvas untuk ambil foto
    const canvas = document.createElement('canvas')
    canvas.width = video.videoWidth
    canvas.height = video.videoHeight
    const ctx = canvas.getContext('2d')
    ctx.drawImage(video, 0, 0)

    // Stop kamera
    stream.getTracks().forEach(track => track.stop())

    // Ubah canvas ke blob dan buat File
    canvas.toBlob(blob => {
      const file = new File([blob], 'camera-photo.jpg', { type: 'image/jpeg' })
      form.file = file
      previewUrl.value = URL.createObjectURL(file)
    }, 'image/jpeg', 0.95)
  } catch (error) {
    alert('Gagal akses kamera: ' + error.message)
  }
}

const handleSubmit = async () => {
  const url = isEdit
    ? `/v1/pemeriksaan/${route.params.id}`
    : `/v1/pemeriksaan`
  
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
    router.push({ name: 'pemeriksaan-list' }) // Ganti sesuai rute kamu
  } catch (err) {
    console.error('Gagal simpan:', err)
  }
}

function removeFile() {
  form.file = null
  previewUrl.value = null
}

onMounted(fetchData)
</script>

<template>
  <VRow>
    <VCol cols="12">
        <h4 class="text-h4 mb-1">
            Pemeriksaan
        </h4>
    </VCol>
    <VCol cols="12">
      <VCard>
        <VCardTitle class="mb-8">
          {{ isEdit ? 'Edit Pemeriksaan' : 'Tambah Pemeriksaan' }}
        </VCardTitle>

        <VCardText>
          <VForm @submit.prevent="handleSubmit">
            <VRow>
              <VCol cols="12" md="4">
                <AppDateTimePicker
                  v-model="form.waktu_pemeriksaan"
                  label="Waktu Pemeriksaan"
                  placeholder="Waktu Pemeriksaan"
                  :config="{ enableTime: true,  time_24hr: true, dateFormat: 'Y-m-d H:i:S' }"
                  clearable
                  required
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="6">
                <VTextField
                  label="Nama"
                  v-model="form.nama"
                  required
                />
              </VCol>
              <VCol cols="12" md="2">
                <VTextField
                  label="Umur (tahun)"
                  v-model="form.umur"
                  type="number"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="8">
                <VTextField
                  label="Alamat"
                  v-model="form.alamat"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="4">
                <VTextField
                  label="Tinggi Badan (cm)"
                  v-model="form.tinggi_badan"
                  type="number"
                />
              </VCol>

              <VCol cols="12" md="4">
                <VTextField
                  label="Berat Badan (kg)"
                  v-model="form.berat_badan"
                  type="number"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="4">
                <VTextField
                  label="Suhu Tubuh (°C)"
                  v-model="form.suhu_tubuh"
                  type="number"
                />
              </VCol>
              <VCol cols="12" md="4">
                <VTextField
                  label="Heart Rate (BPM)"
                  v-model="form.heart_rate"
                  type="text"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="4">
                <VTextField
                  label="Systole"
                  v-model="form.systole"
                  type="number"
                />
              </VCol>

              <VCol cols="12" md="4">
                <VTextField
                  label="Diastole"
                  v-model="form.diastole"
                  type="number"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="4">
                <VTextField
                  label="Respiration Rate"
                  v-model="form.respiration_rate"
                  type="number"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="8">
                <VTextarea
                  label="Hasil Pemeriksaan"
                  v-model="form.hasil_pemeriksaan"
                  auto-grow
                  rows="3"
                />
              </VCol>
            </VRow>
            <VRow>
              <VCol cols="12" md="6">
                <VFileInput
                  label="Upload Berkas Pemeriksaan Sebelumnya"
                  accept="image/*,application/pdf"
                  show-size
                  @change="onFileChange"
                  clearable
                  v-model="form.file"
                  placeholder="Pilih file atau gambar"
                />
              </VCol>

              <VCol cols="12" md="6" class="d-flex align-center">
                <VBtn color="secondary" @click="captureFromCamera" type="button">
                  Ambil Foto Kamera
                </VBtn>
              </VCol>

              <VCol cols="12" v-if="previewUrl" class="my-2">
                <div class="d-flex align-center justify-space-between mb-2">
                  <strong>Preview Berkas:</strong>
                  <VBtn v-if="form.file"icon color="error" @click="removeFile" title="Hapus berkas">
                    <VIcon icon="ri-close-line" />
                  </VBtn>
                </div>

                <div v-if="form.file && form.file.type.startsWith('image/') 
                  || (previewTipe && (previewTipe.startsWith('jpeg') || previewTipe.startsWith('jpg') 
                  || previewTipe.startsWith('png') || previewTipe.startsWith('gif')))">
                  <img :src="previewUrl" alt="Preview Foto" style=" max-block-size: 300px;max-inline-size: 100%;" />
                </div>
                <div v-else-if="form.file && form.file.type === 'application/pdf' || (previewTipe && (previewTipe.startsWith('pdf')))">
                  <embed :src="previewUrl" type="application/pdf" width="100%" height="400px" />
                </div>
                <div v-else>
                  <a :href="previewUrl" target="_blank" rel="noopener noreferrer">
                    Lihat berkas yang diupload
                  </a>
                </div>
              </VCol>
              
              <VCol cols="12" class="d-flex justify-end mt-4">
                <input
                  name="dokter_id"
                  v-model="dokter_id"
                  type="hidden"
                />
                <VBtn type="submit" color="primary">
                  Simpan
                </VBtn>
              </VCol>
            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </VCol>
    </VRow>
</template>
