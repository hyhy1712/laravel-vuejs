<template>
    <base-select
        :fetch-options="fetchOptions"
        :fieldName="fieldName"
        :value="modelValue"
        @update:value="onChange"
    />

</template>

<script setup>

import { ref } from "vue";
import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import {defineEmits, defineProps} from "vue";
import PackageService from "@/services/product/packageServices.js";
import {bus} from "@/libs/bus.js";

const props = defineProps({
    modelValue: [String, Number],
    fieldName: {
        type: Object,
        default: {label: 'name', value: 'id'}
    },
    params: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(['update:modelValue'])
const options = ref([]);
async function fetchOptions() {
    options.value = await new PackageService().getOption(props.params);
    return options.value;
}
function onChange(val) {
    emit('update:modelValue', val)
    const selected = options.value.find(o => o.id === val);
    bus.emit('package-change', selected)
}

</script>
