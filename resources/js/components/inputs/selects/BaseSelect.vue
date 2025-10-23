<template>
        <a-select
            :mode="multiple ? 'multiple' : ''"
            :value="multiple ? (value ?? []) : value"
            :size="size"
            :options="options"
            :max-tag-count="maxTagCount"
            :field-names="fieldName"
            show-search
            :filter-option="filterOption"
            :allow-clear=true
            @change="$emit('update:value', $event)"
            style="width: 100%"
        />
</template>

<script setup>

import {defineProps, ref} from "vue";

const props = defineProps({
    size: {
        type: String
    },
    value: {
        type: [String, Number, Array],
        default: null
    },
    multiple: {
        type: Boolean
    },
    fetchOptions: {
        type: Function,
        required: true
    },
    fieldName: {
        type: Object,
        default: {label: 'name', value: 'id'}
    },
    maxTagCount: {
        type: Number
    },
    optionDisabledField: {
        type: String,
        default: ''
    },
});

const options = ref([]);

const filterOption = (input, option) => {
    const labelKey = props.fieldName.label || 'label';
    return option?.[labelKey]?.toLowerCase().includes(input.toLowerCase());
};

props.fetchOptions().then((data) => {
    const disabledField = props.optionDisabledField;
    options.value = data.map(item => ({
        ...item,
        disabled: item[disabledField] === 0
    }));
});

</script>
