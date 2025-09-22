<script setup>
import { useRoute, useRouter, } from 'vue-router'
import { VForm } from 'vuetify/components/VForm'

import logo from '@images/LOGO-DELTA-SURYA-SIDOARJO-1.png'
import authV1MaskDark from '@images/pages/auth-v1-mask-dark.png'
import authV1MaskLight from '@images/pages/auth-v1-mask-light.png'
import authV1Tree2 from '@images/pages/auth-v1-tree-2.png'
import authV1Tree from '@images/pages/auth-v1-tree.png'
import { $fetch } from 'ofetch'
import { useTheme } from 'vuetify'

const credentials = ref({
  email: '',
  password: '',
  remember: false,
})

const credentialsServer = ref({
  email: 'dwi.wardiansah@gmail.com',
  phone: '085790937791',
})

const vuetifyTheme = useTheme()
const router = useRouter()
const route = useRoute()

const authThemeMask = computed(() => {
  return vuetifyTheme.global.name.value === 'light' ? authV1MaskLight : authV1MaskDark
})

const isPasswordVisible = ref(false)

const errors = ref({
  email: undefined,
  password: undefined,
})

const refVForm = ref()

const login = async () => {
  try {
    const res = await $api('/v1/auth/login', {
      method: 'POST',
      body: {
        email: credentials.value.email,
        password: credentials.value.password,
      },
      onResponseError({ response }) {
        errors.value = response._data.errors
      },
    })
    
    const { accessToken, userData } = res

    localStorage.setItem('accessToken', accessToken)
    localStorage.setItem('userData', JSON.stringify(userData))
    
    const resServer = await $fetch('http://recruitment.rsdeltasurya.com/api/v1/auth', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: {
        email: credentialsServer.value.email,
        password: credentialsServer.value.phone,
      },
      onResponseError({ response }) {
        errors.value = response._data?.errors || { message: 'Login gagal' };
      },
    });

    const { access_token: accessTokenServer } = resServer
    localStorage.setItem('accessTokenServer', accessTokenServer)

    if (route.query.to) {
      router.replace(String(route.query.to))
    } else {
      const userRaw = localStorage.getItem('userData')
      const userData = userRaw ? JSON.parse(userRaw) : null
      const role = userData?.role

      if (role === 'administrator') {
        router.replace({ name: 'dashboard' })
      } else if (role === 'dokter') {
        router.replace({ name: 'dashboard-dokter' })
      } else if (role === 'apoteker') {
        router.replace({ name: 'dashboard-apoteker' })
      } else {
        router.replace({ name: 'login' })
      }
    }


  } catch (error) {
    console.error('Login gagal:', error)
  }
}

const onSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {
      login()
    }
  })
}

watch(credentials, (newVal) => {
  for (const field in newVal) {
    if (errors.value?.[field]) {
      if (newVal[field]) {
        delete errors.value[field]
      }
    }
  }
}, { deep: true })
</script>

<template>
  <!-- eslint-disable vue/no-v-html -->

  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <VCard
      class="auth-card pa-4 pt-7"
      max-width="448"
    >
      <VCardItem class="justify-center">
        <RouterLink
          to="/"
          class="d-flex align-center gap-3"
        >
          <!-- eslint-disable vue/no-v-html -->
          <div class="d-flex">
            <img :src="logo" alt="Logo" width="50" />
          </div>
          <h2 class="font-weight-medium text-2xl text-uppercase">
            MiniProject RS Delta Sidoarjo
          </h2>
        </RouterLink>
      </VCardItem>

      <!-- <VCardText class="pt-2">
        <h4 class="text-h4 mb-1">
          Welcome to Materio! 👋🏻
        </h4>
        <p class="mb-0">
          Please sign-in to your account and start the adventure
        </p>
      </VCardText> -->

      <VCardText>
        <VForm ref="refVForm" @submit.prevent="onSubmit">
          <VRow>
            <!-- email -->
            <VCol cols="12">
              <VTextField
                v-model="credentials.email"
                label="Email"
                type="email"
                autofocus
                :rules="[requiredValidator, emailValidator]"
                :error-messages="errors.email"
              />
            </VCol>

            <!-- password -->
            <VCol cols="12">
              <VTextField
                v-model="credentials.password"
                label="Password"
                placeholder="············"
                :type="isPasswordVisible ? 'text' : 'password'"
                autocomplete="password"
                :append-inner-icon="isPasswordVisible ? 'ri-eye-off-line' : 'ri-eye-line'"
                @click:append-inner="isPasswordVisible = !isPasswordVisible"
                :rules="[requiredValidator]"
                :error-messages="errors.password"
              />

              <!-- remember me checkbox -->
              <div class="d-flex align-center justify-space-between flex-wrap my-6">
                <VCheckbox
                  v-model="credentials.remember"
                  label="Remember me"
                />

                <a
                  class="text-primary"
                  href="javascript:void(0)"
                >
                  Forgot Password?
                </a>
              </div>

              <!-- login button -->
              <VBtn
                block
                type="submit"
              >
                Login
              </VBtn>
            </VCol>
          </VRow>
        </VForm>
      </VCardText>
    </VCard>

    <VImg
      class="auth-footer-start-tree d-none d-md-block"
      :src="authV1Tree"
      :width="250"
    />

    <VImg
      :src="authV1Tree2"
      class="auth-footer-end-tree d-none d-md-block"
      :width="350"
    />

    <!-- bg img -->
    <VImg
      class="auth-footer-mask d-none d-md-block"
      :src="authThemeMask"
    />
  </div>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth";
</style>
