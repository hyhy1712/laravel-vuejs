<template>
    <template v-if="type ==='text'">
        <a-input :value="modelValue" :size="size" :disabled="disabled" @input="handleChangeInput"/>
    </template>
    <template v-if="type ==='password'">
        <a-input-password :value="modelValue" :size="size" :disabled="disabled" @input="handleChangeInput"/>
    </template>
    <template v-if="type ==='number'">
        <a-input :value="modelValue" :size="size" :disabled="disabled" type="number" @input="handleChangeInput"/>
    </template>
    <template v-if="type === 'price'">
        <a-input-number
            :value="modelValue"
            :size="size"
            :disabled="disabled"
            :formatter="value => `${value}`.replace(/\B(?=(\d{3})+(?!\d))/g, ',') + ''"
            :parser="value => value.replace(/\$\s?|(,*)/g, '')"
            style="width: 100%"
            @change="handleChangeInputNumber"
        />
    </template>
    <template v-if="type === 'text-area'">
        <a-textarea :rows="textAreaRow"
                    :value="modelValue"
                    :size="size"
                    :disabled="disabled"
                    :auto-size="{ minRows: 1, maxRows: 8 }"
                    @input="handleChangeInput"
                    allow-clear/>
    </template>
    <template v-if="type ==='datetime-local'">
        <a-input :value="modelValue" type="datetime-local" :size="size" :disabled="disabled"
                 @input="handleChangeInput"/>
    </template>
    <template v-if="type ==='date'">
        <date-picker :value="modelValue" :size="size" :disabled="disabled"  @update:value="handleChangeRangePicker"/>
    </template>
    <template v-if="type ==='range-picker'">
        <range-picker
            :value="modelValue"
            :size="size"
            :disabled="disabled"
            @update:value="handleChangeRangePicker"
           />
    </template>
    <template v-if="type ==='phone'">
        <a-input :value="modelValue" type="phone" :size="size" :disabled="disabled" @input="handleChangeInput"/>
    </template>
    <template v-if="type ==='select'">
        <a-select
            :value="multiple ? (modelValue ?? []) : modelValue"
            :size="size"
            :disabled="disabled"
            :options="options"
            :max-tag-count="multiple ? maxTagCount : undefined"
            :mode="multiple ? 'multiple' : ''"
            :field-names="{ label: 'label', value: 'value' }"
            show-search
            :filter-option="filterOption"
            style="width: 100%"
            @change="handleChangeSelect"
            :allow-clear=true
        />
    </template>
    <template v-if="type === 'entity-select'">
        <component :is="entitySelectMapComponent[entity]"
                   :value="modelValue"
                   :multiple="multiple"
                   :size="size"
                   :disabled="disabled"
                   :params="params"
                   :max-tag-count="maxTagCount"
                   :option-disabled-field="optionDisabledField"
                   :field-name="fieldNameSelect"
                   @update:value="handleChangeSelect"
        ></component>
    </template>
    <template v-if="type === 'switch'">
        <br>
        <a-switch
            :checked="modelValue"
            :size="size === 'small' ? 'small' : 'default'"
        :disabled="disabled"
        @change="handleChangeSwitch"
        />

    </template>

    <template v-if="type === 'select-province-district'">
        <select-province-district
            :input-key="inputKey ?? {}"
            :size="size"
            :errors="errors ?? {}"
            :style-added="styleAdded ?? ''"
            :form-data="formData"></select-province-district>
    </template>

    <template v-if="type === 'select-region-province-district'">
        <select-region-province-district
            :input-key="inputKey ?? {}"
            :size="size"
            :errors="errors ?? {}"
            :style-added="styleAdded ?? ''"
            :form-data="formData"></select-region-province-district>
    </template>

    <template v-if="type === 'search-select'">
        <component :is="entitySelectMapComponent[entity]" :value="modelValue" :multiple="multiple" :size="size"
                   :max-tag-count="maxTagCount"
                   @update:value="handleChangeSelect"></component>
    </template>
</template>

<script setup>

import {defineProps, defineEmits} from "vue";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import SelectRole from "@/components/inputs/selects/SelectRole.vue";
import SelectDepartment from "@/components/inputs/selects/SelectDepartment.vue";
import SelectProvinceDistrict from "@/components/inputs/selects/SelectProvinceDistrict.vue";
import SelectRegionProvinceDistrict from "@/components/inputs/selects/SelectRegionProvinceDistrict.vue";
import SelectUser from "@/components/inputs/selects/SelectUser.vue";
import SelectUserSale from "@/components/inputs/selects/SelectUserSale.vue";
import SelectSearchProduct from "@/components/inputs/selects/search/SelectSearchProduct.vue";
import SelectCampaign from "@/components/inputs/selects/SelectCampaign.vue";
import SelectCategory from "@/components/inputs/selects/SelectCategory.vue";
import SelectProvince from "@/components/inputs/selects/SelectProvince.vue";
import SelectCampaignAttribute from "@/components/inputs/selects/SelectCampaignAttribute.vue";
import SelectProductGroup from  "@/components/inputs/selects/SelectProductGroup.vue"
import SelectGroup from  "@/components/inputs/selects/SelectGroup.vue"
import SelectAiAnalysisProblem from  "@/components/inputs/selects/SelectAiAnalysisProblem.vue"
import RangePicker from "@/components/inputs/date/RangePicker.vue";
import DatePicker from "@/components/inputs/date/DatePicker.vue";
import SelectDistrict from "@/components/inputs/selects/SelectDistrict.vue";
import SelectSearchUser from "@/components/inputs/selects/search/SelectSearchUser.vue";
import SelectPosm from "@/components/inputs/selects/SelectPosm.vue";
import SelectProduct from "@/components/inputs/selects/SelectProduct.vue";
defineProps({
    size: {
        type: String,
        default: 'medium'
    },
    type: {
        type: String,
        required: true
    },
    textAreaRow: {
        type: Number,
        default: 1
    },
    modelValue: {
        type: [String, Number, Array, Object, Boolean],
        default: null
    },
    options: {
        type: Array,
        default: null
    },
    maxTagCount: {
        type: Number,
        default: 5
    },
    multiple: {
        default: false
    },
    disabled: {
        default: false
    },
    entity: {
        type: String,
        required: false
    },
    errors: {
        type: [Array, Object],
        default: {}
    },
    inputKey: {
        type: [String, Array, Object],
        default: {}
    },
    formData: {
        type: Object,
        default: {}
    },
    styleAdded: {
        type: String,
        default: ''
    },
    optionDisabledField: {
        type: String,
        default: ''
    },
    fieldNameSelect: {
        type: Object,
        default: {label: 'name', value: 'id'}
    },
    params: {
        type: Object,
        default: () => ({})
    }
});
const entitySelectMapComponent = {
    [EntitySelectConstant.ROLE]: SelectRole,
    [EntitySelectConstant.DEPARTMENT]: SelectDepartment,
    [EntitySelectConstant.PROVINCE_DISTRICT]: SelectProvinceDistrict,
    [EntitySelectConstant.USER]: SelectUser,
    [EntitySelectConstant.SEARCH_PRODUCT]: SelectSearchProduct,
    [EntitySelectConstant.PRODUCT]: SelectProduct,
    [EntitySelectConstant.USER_SALE]: SelectUserSale,
    [EntitySelectConstant.SEARCH_USER]: SelectSearchUser,
    [EntitySelectConstant.CAMPAIGN]: SelectCampaign,
    [EntitySelectConstant.CATEGORY]: SelectCategory,
    [EntitySelectConstant.PROVINCE]: SelectProvince,
    [EntitySelectConstant.DISTRICT]: SelectDistrict,
    [EntitySelectConstant.CAMPAIGN_ATTRIBUTE]: SelectCampaignAttribute,
    [EntitySelectConstant.PRODUCT_GROUP]: SelectProductGroup,
    [EntitySelectConstant.GROUP]: SelectGroup,
    [EntitySelectConstant.POSM]: SelectPosm,
    [EntitySelectConstant.AI_ANALYSIS_PROBLEM]: SelectAiAnalysisProblem
};

const emit = defineEmits(['update:modelValue']);
const handleChangeRangePicker = (value) => {
    emit('update:modelValue', value);
};

const handleChangeSelect = (value) => {
    emit('update:modelValue', value);
};

const handleChangeSwitch = (checked) => {
    emit('update:modelValue', checked);
};
const handleChangeInput = (event) => {
    emit('update:modelValue', event.target.value);
};
const handleChangeInputNumber = (event) => {
   emit('update:modelValue', event);
};
const filterOption = (input, option) => {
    return option?.label?.toLowerCase().includes(input.toLowerCase());
};
</script>
