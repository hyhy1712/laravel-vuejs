<template>
    <base-select
        :key="provinceId"
        :fetch-options="fetchOptions"
        :fieldName="fieldName"
        :value="value"
        @update:value="val => emit('update:value', val)"
    />
</template>

<script setup>
import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import {defineProps, ref, onMounted, onBeforeUnmount, defineEmits, nextTick} from "vue";
import DistrictService from "@/services/address/districtService.js";
import {bus} from "@/libs/bus";

const provinceId = ref(null)

const props = defineProps({
    value: [String, Number, Array],
    fieldName: {
        type: Object,
        default: () => ({label: "name", value: "id"})
    },
    params: {
        type: Object,
        default: () => ({})
    }
})
const emit = defineEmits(["update:value"])

function fetchOptions() {
    return new DistrictService().getOption({province_id: provinceId.value, ...props.params});
}

function handleProvinceChange(val) {
    emit("update:value", null)   // clear district value
    nextTick(() => provinceId.value = val) // load lại options theo tỉnh mới
}

onMounted(() => bus.on("province-change", handleProvinceChange))
onBeforeUnmount(() => bus.off("province-change", handleProvinceChange))
</script>
