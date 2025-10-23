<template>
    <base-select :fetch-options="fetchOptions" :fieldName="fieldName"></base-select>
</template>

<script setup>

import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import {defineProps} from "vue";
import CampaignService from "@/services/campaign/campaignService.js";

const props = defineProps({
    fieldName: {
        type: Object,
        default: {label: 'name', value: 'id'}
    }
    ,
    params: {
        type: Object,
        default: () => ({})
    }
});
function fetchOptions() {
    return new CampaignService().getOption(props.params);
}

</script>
