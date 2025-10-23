<template>
    <base-select-search :fetch-options="fetchOptions"></base-select-search>
</template>

<script setup>

import BaseSelectSearch from "@/components/inputs/selects/search/BaseSelectSearch.vue";
import PackageService from "@/services/product/packageServices.js";

function fetchOptions(params) {
    return new PackageService().getOption(params);
}

</script>
