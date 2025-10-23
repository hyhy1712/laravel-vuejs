<template>
    <a-button class="app-btn-secondary" :size="size">
        <template #icon>
            <img src="@assets/images/icon/upload.svg" alt="" class="me-1">
        </template>
        {{ $t('common.buttons.import') }}
    </a-button>
</template>

<script>
import BaseButton from "@/components/buttons/BaseButton.vue";

export default {
    extends: BaseButton
}
</script>
