<script setup>
import AnalyticsAward from '@/views/dashboard/AnalyticsAward.vue';
import AnalyticsWeeklyOverview from '@/views/dashboard/AnalyticsWeeklyOverview.vue';

</script>

<template>
  <VRow class="match-height">
    <VCol
      cols="12"
      lg="12"
      sm="12"
    >
      <AnalyticsAward />
    </VCol>
    <VCol
      cols="12"
      lg="12"
      sm="12"
    >
      <AnalyticsWeeklyOverview />
    </VCol>
  </VRow>
</template>
