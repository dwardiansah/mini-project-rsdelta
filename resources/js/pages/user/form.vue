<script setup>
import { useApi } from '@/composables/useApi';
import { onMounted, reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const userRawData = localStorage.getItem('userData')
const userData = JSON.parse(userRawData)

const page_title = 'User Management'
const page_subtitle = ''

const route = useRoute()
const router = useRouter()

const isEdit = !!route.params.id

const form = reactive({
  name: '',
  email: '',
  password: null,
  role: null
})

const fetchData = async () => {
  if (isEdit) {
    const res = await useApi(`/v1/user/${route.params.id}`)
    Object.assign(form, res.data.value.result)

    console.log('form :>> ', res.data.value.result)
  }
}
const handleSubmit = async () => {
  const url = isEdit
    ? `/v1/user/${route.params.id}`
    : `/v1/user`
  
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
    router.push({ name: 'user-list' }) // Ganti sesuai rute kamu
  } catch (err) {
    console.error('Gagal simpan:', err)
  }
}

onMounted(() => {
  fetchData()
})
</script>

<template>
  <VRow>
    <VCol cols="12">
        <h4 class="text-h4 mb-1">
            {{ page_title }}
        </h4>
    </VCol>
    <VCol cols="12">
			<VCard class="mb-6">
				<VCardItem>
					<VCardTitle>Form User</VCardTitle>
				</VCardItem>

				<VCardText>
					<VForm
            lazy-validation
            @submit.prevent="handleSubmit"
          >
            <VRow>
              <!-- Nama -->
              <VCol cols="12">
                <VTextField
                  id="name"
                  label="Nama"
                  placeholder="Nama"
                  v-model="form.name"
                  :rules="[requiredValidator]"
                  required
                />
              </VCol>

              <!-- Email -->
              <VCol cols="12">
                <VTextField
                  id="email"
                  label="Email"
                  placeholder="Email"
                  type="email"
                  v-model="form.email"
                  :rules="[requiredValidator, emailValidator]"
                  required
                />
              </VCol>

              <!-- Password -->
              <VCol cols="12">
                <VTextField
                  id="password"
                  label="Password"
                  placeholder="Password"
                  type="password"
                  v-model="form.password"
                  :rules="[requiredValidator, passwordValidator]"
                  required
                />
              </VCol>

              <!-- Retype Password -->
              <VCol cols="12">
                <VTextField
                  id="confirmPassword"
                  label="Retype Password"
                  placeholder="Retype Password"
                  type="password"
                  v-model="form.confirmPassword"
                  :rules="[requiredValidator, confirmedValidator(form.password, form.confirmPassword)]"
                  required
                />
              </VCol>
              <VCol cols="12">
                <VSelect
                  id="role"
                  label="Role"
                  placeholder="Role"
                  v-model="form.role"
                  :items="[{ value: 'administrator', title: 'Administrator' }, { value: 'dokter', title: 'Dokter' }, { value: 'apoteker', title: 'Apoteker' }]"
                  :rules="[requiredValidator]"
                  required
                />
              </VCol>

              <!-- Submit Button -->
              <VCol cols="12">
                <VBtn type="submit" color="primary">
                  Submit
                </VBtn>
              </VCol>
            </VRow>
          </VForm>

				</VCardText>
			</VCard>
		</VCol>
	</VRow>
</template>
