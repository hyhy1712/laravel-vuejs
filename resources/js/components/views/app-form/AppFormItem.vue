<template>
    <div :class="['row', formRowClass]">
        <div class="form-section-title" v-if="formSectionTitle !==''">
            <h3><b>{{ formSectionTitle }}</b></h3>
        </div>
        <div :class="classWrapperFormItem">
            <a-form-item
                v-for="(field, index) in fields"
                :key="index"
                :validateStatus="localErrors[field.key] && !field.hiddenTitleAndError ? 'error' : undefined"
                :help="localErrors[field.key] && !field.hiddenTitleAndError ? localErrors[field.key] : undefined"
                :class="[classFormItem, field.classAdvancedFormItem ?? '']"
            >
        <span v-if="!field.hiddenTitleAndError">
          {{ field.name }}
          <span class="text-danger" v-if="field.required">*</span>
        </span>

                <app-input
                    v-model="formData[field.key]"
                    :input-key="field.key"
                    :type="field.type"
                    :options="field.options ?? []"
                    :entity="field.entity ?? null"
                    :multiple="field.multiple ?? false"
                    :disabled="field.disabled ?? false"
                    :errors="localErrors ?? {}"
                    :form-data="formData"
                    :max-tag-count="field.maxTagCount ?? 5"
                    :size="field.size ?? sizeInput"
                    :option-disabled-field="field.optionDisabledField ?? ''"
                    :field-name-select="field.fieldName"
                    :params="field.params ?? {}"
                />
            </a-form-item>
        </div>
    </div>
</template>

<script setup>
import AppInput from '@/components/inputs/AppInput.vue';
import {translate} from "@/helpers/commonHelper.js";

defineProps({
    sizeInput: {
        type: String,
        default: 'medium'
    },
    fields: Array,
    formData: Object,
    localErrors: Object,
    formSectionTitle: {
        type: String,
        default: ''
    },
    classWrapperFormItem: {
        type: String,
        default: ''
    },
    formRowClass: {
        type: String,
        default: ''
    },
    classFormItem: {
        type: String,
        default: ''
    }
});
</script>
