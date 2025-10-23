<template>
    <base-select :fetch-options="fetchOptions"></base-select>
</template>

<script setup>

import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import AiAnalysisProblemService from "@/services/ai/aiAnalysisProblemService.js";

function fetchOptions() {
    return new AiAnalysisProblemService().getOptions();
}

</script>
