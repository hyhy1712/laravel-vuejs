<template>
    <a-space :direction="'vertical'" :size="size" style="width: 100%;">
        <a-date-picker
            v-model:value="innerValue"
            :disabled="disabled"
            :format="dateFormat"
            :value-format="dateFormat"
            :size="size"
            @change="onChange"
            style="width: 100%;"
        />
    </a-space>
</template>

<script setup>
import { defineProps, defineEmits, ref, watch } from 'vue';

const emit = defineEmits(['update:value', 'change']);

const dateFormat = 'YYYY-MM-DD';

const props = defineProps({
    size: String,
    value: [String, Number, Object, null],
    disabled: {type: Boolean, default: false}
});

const innerValue = ref(null);

watch(
    () => props.value,
    (val) => {
        innerValue.value = val || null;
    },
    {immediate: true}
);

const onChange = (value, dateString) => {
    const next = dateString || null;
    emit('update:value', next);
};
</script>
