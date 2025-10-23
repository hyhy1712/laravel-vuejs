<template>
    <a-button :size="size" class="ms-3 mt-3 app-btn-primary">
        {{ $t('common.buttons.search') }}
    </a-button>
</template>

<script>
import BaseButton from "@/components/buttons/BaseButton.vue";

export default {
    extends: BaseButton
}
</script>
