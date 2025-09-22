<script setup>
import { ref } from 'vue';
import DefaultLayoutWithVerticalNav from './components/DefaultLayoutWithVerticalNav.vue';

const isFallbackStateActive = ref(false)
</script>

<template>
  <DefaultLayoutWithVerticalNav>
    <RouterView v-slot="{ Component }">
      <Suspense
        :timeout="0"
        @fallback="isFallbackStateActive = true"
        @resolve="isFallbackStateActive = false"
      >
        <template #default>
          <Component :is="Component" />
        </template>

        <template #fallback>
          <div class="d-flex justify-center align-center" style="block-size: 100vh;">
            <span>Loading...</span>
            <!-- Bisa ganti dengan Vuetify loader seperti <VProgressCircular /> -->
          </div>
        </template>
      </Suspense>
    </RouterView>
  </DefaultLayoutWithVerticalNav>
</template>

<style lang="scss">
@use "@layouts/styles/default-layout";
</style>
