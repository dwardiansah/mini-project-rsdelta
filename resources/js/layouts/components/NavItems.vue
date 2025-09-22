<script setup>
import VerticalNavGroup from '@layouts/components/VerticalNavGroup.vue';
import VerticalNavLink from '@layouts/components/VerticalNavLink.vue';

const userRawData = localStorage.getItem('userData')
const userData = JSON.parse(userRawData)

</script>

<template>
  
   <VerticalNavLink
      v-if="userData.role === 'administrator'"
      :item="{
        title: 'Dashboards',
        to: '/dashboard',
        icon: 'ri-home-smile-line',
      }"
    />
    <VerticalNavLink
      v-if="userData.role === 'dokter'"
      :item="{
        title: 'Dashboards',
        to: '/dashboard-dokter',
        icon: 'ri-home-smile-line',
      }"
    />
    <VerticalNavLink
      v-if="userData.role === 'apoteker'"
      :item="{
        title: 'Dashboards',
        to: '/dashboard-apoteker',
        icon: 'ri-home-smile-line',
      }"
    />

  <VerticalNavGroup
    v-if="userData.role === 'administrator' || userData.role === 'dokter'"
    :item="{
      title: 'Dokter',
      icon: 'ri-file-copy-line',
    }"
  >
    <VerticalNavLink
      :item="{
        title: 'Pemeriksaan',
        to: '/pemeriksaan-list',
      }"
    />
    <VerticalNavLink
      :item="{
        title: 'Resep Obat',
        to: '/resep-obat-list',
      }"
    />
  </VerticalNavGroup>

  <VerticalNavGroup
    v-if="userData.role === 'administrator' || userData.role === 'apoteker'"
    :item="{
      title: 'Apoteker',
      icon: 'ri-file-copy-line',
    }"
  >
    <VerticalNavLink
      :item="{
        title: 'Resep Obat',
        to: '/resep-obat-list',
      }"
    />
  </VerticalNavGroup>
  <VerticalNavLink
      v-if="userData.role === 'administrator'"
      :item="{
        title: 'user',
        to: '/user-list',
        icon: 'ri-user-line',
      }"
    />

</template>
