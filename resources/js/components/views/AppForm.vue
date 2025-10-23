<template>
    <a-form
        :model="formData"
    >
        <div class="row">
            <div :class="classWrapperFormItem">
                <a-form-item
                    v-for="(field,index) in fields"
                    :key="index"
                    :validateStatus="localErrors[field.key] && !field.hiddenTitleAndError ? 'error' : undefined"
                    :help="localErrors[field.key] && !field.hiddenTitleAndError ? localErrors[field.key]: undefined"
                    :class="[classFormItem, field.classAdvancedFormItem ?? '']"
                >
                    <span v-if="!field.hiddenTitleAndError">{{ field.name }}<span class="text-danger"
                                                                                  v-if="field.required">*</span></span>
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
                        :option-disabled-field="field.optionDisabledField ?? ''"
                        :field-name-select="field.fieldName"
                    >
                    </app-input>
                </a-form-item>
            </div>
        </div>

        <slot name="more-field" :formData="formData"></slot>

        <div class="d-flex justify-content-center">
            <button-save v-if="hasSubmit" @click="submit"></button-save>
            <button-cancel v-if="hasCancel" @click="cancel"></button-cancel>
        </div>

    </a-form>
</template>

<script setup>

import {ref, watch, toRef} from "vue";
import AppInput from "@/components/inputs/AppInput.vue";
import ButtonCancel from "@/components/buttons/ButtonCancel.vue";
import ButtonSave from "@/components/buttons/ButtonSave.vue";
import {capitalizeFirstLetter, cloneObject, isEmptyObject, isset} from "@/helpers/commonHelper.js";
import {useErrorNormalizerWatch} from "@/composables/useErrorNormalizerWatch.js";

const props = defineProps({
    fields: {
        type: Array,
        default: []
    },
    sourceData: {
        type: Object,
        default: {}
    },
    errors: {
        type: [Array, Object],
        default: {}
    },
    classWrapperFormItem: {
        type: String,
        default: ''
    },
    classFormItem: {
        type: String,
        default: ''
    },
    submit: {
        type: Function,
        required: true
    },
    cancel: {
        type: Function,
        default: null
    },
    hasCancel: {
        type: Boolean,
        default: true
    },
    hasSubmit: {
        type: Boolean,
        default: true
    }
});

const localErrors = ref({});

//If is empty props.sourceData => create record, formData = {} will not save old formData when create another record
//If not empty props.sourceData => update record
const formData = ref(props.sourceData);

const prepareFormData = () => {
    props.fields.forEach(field => {
        //Set default value for field if empty sourceData
        if (isEmptyObject(props.sourceData) && isset(field.default_value)) {
            formData.value[field.key] = field.default_value;
        }
        if (field.type === 'switch') {
            formData.value[field.key] = Boolean(formData.value[field.key]);
        }
    });
}
prepareFormData();

const submit = () => {
    const data = props.fields.reduce((result, field) => {
        if (!field.disabled) {
            if (typeof field.key === 'object') {
                Object.keys(field.key).forEach((key) => {
                    result[field.key[key]] = formData.value[field.key[key]];
                });
            } else if (formData.value.hasOwnProperty(field.key)) {
                result[field.key] = formData.value[field.key];
            }
        }
        return result;
    }, {});
    props.submit(data);
}

const cancel = () => {
    props.cancel();
}

useErrorNormalizerWatch(toRef(props, 'errors'), localErrors);


</script>
