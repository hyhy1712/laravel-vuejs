<template>
    <base-select :fetch-options="fetchOptions" :fieldName="fieldName"></base-select>
</template>

<script setup>

import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import {defineProps} from "vue";
import CampaignAttributeService from "@/services/campaign/campaignAttributeService.js";

const props = defineProps({
    fieldName: {
        type: Object
    }
});
const sourceTypeCampaignAttribute = 1;
function fetchOptions() {
    return new CampaignAttributeService().getOption({ type: sourceTypeCampaignAttribute });
}

</script>
