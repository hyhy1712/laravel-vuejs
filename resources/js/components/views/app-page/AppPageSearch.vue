<template>
    <div class="d-sm-flex justify-content-end row row-cols-sm-auto m-0 mb-sm-3">
        <a-space direction="vertical" style="padding:0px">
            <a-input-search
                v-model:value="searchData.keyword"
                enter-button
                @search="onSearch"
                :size='sizeButton'
                :allowClear="true"
                :placeholder="$t('common.placeholder.quick_search')"
            />
        </a-space>
        <a-dropdown :trigger="['click']" v-if="advancedSearchInput.length > 0"
                    v-model:open="visibleAdvancedSearch" @openChange="handleVisibleChangeAdvancedSearch">
            <template #overlay @click.prevent>
                <div class="wrapper-advanced-search"
                     style="padding:16px;background-color:#fff; box-shadow: 0px 0px 4px rgba(0, 0, 0, 0.25); border-radius: 2px;">
                    <div class="advanced-search-input d-flex flex-wrap">
                        <template v-for="(input, index) in advancedSearchInput" :key="index">
                            <div class="mb-2 col-12 col-sm-6" :class="[input.classAdvancedFormItem ?? '']"
                                 style="padding: 1%;">
                                <div>{{ input.name }}</div>
                                <app-input
                                    v-model="searchData[input.key]"
                                    :input-key="input.key"
                                    :type="input.type"
                                    :options="input.options ?? []"
                                    :entity="input.entity ?? null"
                                    :multiple="input.multiple ?? false"
                                    :style-added="input.styleAdded ?? ''"
                                    :form-data="searchData ?? {}"
                                    :size="input.size ?? size"
                                    :field-name-select="input.fieldName"
                                >
                                </app-input>
                            </div>
                        </template>
                    </div>
                    <div class="advanced-search-button" style="margin-top:100px">
                        <div class="d-flex justify-content-center">
                            <button-search @click="submitAdvancedSearch" class="m-1"></button-search>
                            <button-reset-search @click="resetAdvancedSearch" class="m-1"></button-reset-search>
                        </div>
                    </div>
                </div>
            </template>
            <a-button class="mt-2 mt-sm-0 ms-0 ms-sm-2 app-btn-primary" :size='sizeButton'>
                {{ $t('common.buttons.advanced') }}
            </a-button>
        </a-dropdown>
    </div>
</template>

<script setup>

import {ref, defineProps, defineModel} from "vue";
import ButtonSearch from "@/components/buttons/ButtonSearch.vue";
import ButtonResetSearch from "@/components/buttons/ButtonResetSearch.vue";
import AppInput from "@/components/inputs/AppInput.vue";
import {cloneObject} from "@/helpers/commonHelper.js";
import SelectProvinceDistrict from "@/components/inputs/selects/SelectProvinceDistrict.vue";

const props = defineProps({
    size: {
        type: String,
        default: 'medium'
    },
    sizeButton: {
        type: String,
        default: 'medium'
    },
    defaultSearchData: {
        type: Object,
        default: {}
    },
    fetchData: {
        type: Function,
        required: true
    },
    advancedSearchInput: {
        type: Array,
        default: []
    }
});

const searchData = defineModel('searchData')

//search
const onSearch = () => {
    removeSearchDataAdvanced();
    props.fetchData();
}

const removeSearchDataAdvanced = () => {
    const keyword = searchData.value.keyword;

    Object.keys(searchData.value).forEach(key => {
        delete searchData.value[key];
    });

    setDefaultSearchData();

    if (keyword) {
        searchData.value.keyword = keyword;
    }
    //    TODO xem lại phần này, reset xong nhưng option vẫn giữ giá trị đã chọn
}

const setDefaultSearchData = () => {
    Object.assign(searchData.value, cloneObject(props.defaultSearchData));
}

//Advanced search
const visibleAdvancedSearch = ref(false);

const handleVisibleChangeAdvancedSearch = (visible) => {
    if (visible === false) {
        // TODO set lại advanced search bằng giá trị từ url, tránh trường hợp nhập xong không submit thì ẩn đi vẫn giữ giá trị cũ
    }
}

const submitAdvancedSearch = () => {
    delete searchData.value.keyword;
    Object.assign(searchData.value, cloneObject(props.defaultSearchData));
    props.fetchData();
    visibleAdvancedSearch.value = false;
}

const resetAdvancedSearch = () => {
    removeSearchDataAdvanced();
    props.fetchData();
    visibleAdvancedSearch.value = false;
}

</script>


<style lang="scss" scoped>

:deep(.ant-input-search-button) {
    background: var(--button-search-color);
}

.wrapper-advanced-search{
    width: 70vh;
}

@media (max-width: 768px) {
    .wrapper-advanced-search{
        width: 100%;
    }
}

</style>
