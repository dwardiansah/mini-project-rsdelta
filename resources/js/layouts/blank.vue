<template>
  <div class="layout-wrapper layout-blank">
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
            <VProgressCircular indeterminate color="primary" />
          </div>
        </template>
      </Suspense>
    </RouterView>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const isFallbackStateActive = ref(false)
</script>
