<template>
    <slot :visible='visible' :toggle-visible='toggleVisible' />
</template>

<script setup lang="ts">
    import { ref } from 'vue'

    const visible = ref(false)

    function toggleVisible() {
        visible.value = !visible.value
    }
</script>
