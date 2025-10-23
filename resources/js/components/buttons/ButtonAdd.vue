<template>
    <a-button class="app-btn-primary" :size="size">
        <template #icon>
            <img src="@assets/images/icon/create.svg" alt="" class="me-1">
        </template>
        {{ $t('common.buttons.add') }}
    </a-button>
</template>

<script>
import BaseButton from "@/components/buttons/BaseButton.vue";

export default {
    extends: BaseButton
}
</script>
