<template>
    <a-button class="app-btn-info" :size="size">
        <template #icon>
            <img src="@assets/images/icon/download.svg" alt="" class="me-1">
        </template>
        {{ $t('common.buttons.export') }}
    </a-button>
</template>

<script>
import BaseButton from "@/components/buttons/BaseButton.vue";

export default {
    extends: BaseButton
}
</script>
