<template>
  <BaseHeader />
  <main class="container mx-auto text-white px-4">
    <slot/>
  </main>
</template>
<script>
import BaseHeader from '@components/layout/BaseHeader.vue'
export default {
  components: {
    BaseHeader
  }
}
</script>
