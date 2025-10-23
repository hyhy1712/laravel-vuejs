<template>
    <base-select
        :fetch-options="fetchOptions"
        :fieldName="fieldName"
        :value="modelValue"
        @update:value="onChange"
    />
</template>

<script setup>
import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import { defineProps, defineEmits } from "vue";
import ProvinceService from "@/services/address/provinceService.js";
import { bus } from "@/libs/bus"; // import mitt bus

const props = defineProps({
    modelValue: [String, Number],
    fieldName: {
        type: Object,
        default: () => ({ label: 'name', value: 'id' })
    },
    params: {
        type: Object,
        default: () => ({})
    }
})
const emit = defineEmits(['update:modelValue'])

function fetchOptions() {
    return new ProvinceService().getOption(props.params);
}

function onChange(val) {
    emit('update:modelValue', val)   // để cha xài v-model
    bus.emit('province-change', val) // bắn event ra ngoài cho Huyện
}
</script>
