<script setup>
import trophy from '@images/misc/trophy.png';

const userRawData = localStorage.getItem('userData')
const userData = JSON.parse(userRawData)
</script>

<template>
  <VCard class="position-relative">
    <VCardText>
      <div class="mb-2">
        <h5 class="text-h5">
          Selamat Datang, {{ userData.name }} <span class="text-high-emphasis">🎉</span>
        </h5>
      </div>
      <VBtn class="mt-8" :onclick="() => $router.push('/pemeriksaan')">
        Pemeriksaan
      </VBtn>
    </VCardText>

    <!-- Trophy -->
    <VImg
      :src="trophy"
      class="trophy"
    />
  </VCard>
</template>

<style lang="scss">
.v-card .trophy {
  position: absolute;
  inline-size: 5.188rem;
  inset-block-end: 1.25rem;
  inset-inline-end: 1.25rem;
}
</style>
