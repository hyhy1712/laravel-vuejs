<template>
    <base-select-search :fetch-options="fetchOptions" :field-name="{ label: 'username', value: 'id' }">

    </base-select-search>
</template>

<script setup>

import BaseSelectSearch from "@/components/inputs/selects/search/BaseSelectSearch.vue";
import UserService from "@/services/system/userService.js";

function fetchOptions(params) {
    return new UserService().getOption(params);
}

</script>
