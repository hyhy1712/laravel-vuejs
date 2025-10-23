<template>
    <a-dropdown>
        <template #overlay>
            <a-menu>
                <a-menu-item
                    v-for="(item) in menuItems"
                    @click="item.onAction"
                    :disabled="item.disabled ?? false"
                >
                    {{ item.label }}
                </a-menu-item>
            </a-menu>
        </template>
        <a-button :size="size" class="app-btn-primary">
            {{ buttonLabel }}
            <img src="@assets/images/icon/chevron-down.svg" alt="" class="ms-1">
        </a-button>
    </a-dropdown>
</template>

<script setup>

import {defineProps} from "vue";
import {modalConfirm} from "@/helpers/modalHelper.js";
import {translate} from "@/helpers/commonHelper.js";

const props = defineProps({
    size: {
        type: String,
        default: 'medium'
    },
    buttonLabel: {
        type: String,
        required: true
    },
    menuItems: {
        type: Array,
        required: true
    }
});

</script>

