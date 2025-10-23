<template>
    <a-space :direction="'vertical'" :size="size" style="width: 100%;">
        <a-range-picker
            v-model:value="rangePicker"
            :disabled="disabled"
            :format="dateFormat"
            :value-format="dateFormat"
            @change="$emit('update:value', handleChangeRangePicker($event))"
            style="width: 100%;"
        />
    </a-space>
</template>
<script setup>
import {defineProps, onMounted, ref, watch} from 'vue';
const rangePicker = ref(null);
const dateFormat = 'DD/MM/YYYY';
const props = defineProps({
    size: String,
    value: [String, Number, Array, Object],
    disabled: {
        default: false
    }
});
const handleChangeRangePicker = (value) => {
    if (!value || value.length !== 2) {
        return;
    }
    const [start, end] = value;
    return start +' '+ end;
};
const getValueStartTimeAndEndTime = () => {
    const value = props.value;
    const result = value?.split(' ');
    rangePicker.value = result;
};

watch(() => props.value,
    () => {getValueStartTimeAndEndTime() },
    { immediate: true } // chạy luôn lần đầu nếu cần
)
</script>
