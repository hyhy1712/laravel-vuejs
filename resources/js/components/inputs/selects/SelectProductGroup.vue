<template>
    <base-select :fetch-options="fetchOptions" :fieldName="fieldName"></base-select>
</template>

<script setup>

import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import {defineProps} from "vue";

const props = defineProps({
    fieldName: {
        type: Object,
        default: {label: 'value', value: 'id'}
    }
});
function fetchOptions() {
    return [];
}

</script>
