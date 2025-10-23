<template>
    <div class="page-title">
        <h2><b>{{ pageTitle }}</b></h2>
    </div>
    <div class="page-search">
        <app-page-search
            v-if="canSearch"
            :size-button="sizeButton"
            :fetch-data="fetchData"
            :advanced-search-input="advancedSearchInput"
            :default-search-data="defaultSearchData"
            v-model:search-data="searchData"
        />
    </div>
    <div class="page-button">
        <app-page-button
            :size-button="sizeButton"
            :fetch-data="fetchData"
            :action-add="actionAdd"
            :action-export="actionExport"
            :action-import="actionImport"
            :action-bulk="actionBulk"
            :action-carousel="actionCarousel"
            :click-import="clickImport"
            v-model:selected-row="selectedRow"
            v-model:search-data="searchData"
        >
        </app-page-button>
    </div>
    <div class="page-content">
        <app-page-table
            :columns="columns"
            :data-table="dataTable"
            :fetch-data="fetchData"
            :action-edit="actionEdit"
            :action-on-row="actionOnRow"
            :action-context-on-row="actionContextOnRow"
            :table-scroll="tableScroll"
            v-model:selected-row="selectedRow"
            v-model:search-data="searchData"
        />
    </div>
</template>

<script setup>

import {ref, defineProps} from "vue";
import {isEmptyObject, translate, cloneObject} from "@/helpers/commonHelper.js";
import router from "@/router/index.js";
import AppPageSearch from "@/components/views/app-page/AppPageSearch.vue";
import AppPageButton from "@/components/views/app-page/AppPageButton.vue";
import AppPageTable from "@/components/views/app-page/AppPageTable.vue";

const props = defineProps({
    sizeButton: {
        type: String,
        default: 'medium'
    },
    pageTitle: {
        type: String,
        required: true
    },
    columns: {
        type: Array,
        default: []
    },
    advancedSearchInput: {
        type: Array,
        default: []
    },
    fetchData: {
        type: Function,
        required: true
    },
    canSearch: {
        type: Boolean,
        default: true
    },
    actionAdd: {
        type: Function,
        default: null
    },
    actionEdit: {
        type: Function,
        default: null
    },
    actionExport: {
        type: Function,
        default: null
    },
    actionImport: {
        type: Function,
        default: null
    },
    actionOnRow: {
        type: Function,
        default: null
    },
    actionContextOnRow: {
        type: Function,
        default: null
    },
    actionBulk: {
        type: Array,
        default: []
    },
    actionCarousel: {
        type: Object,
        default: null
    },
    clickImport: {
        type: Function,
        default: null
    },
    tableScroll: {
        type: Object,
        default: {x: 'max-content'}
    },
});

const columns = cloneObject(props.columns, 'array');

columns.unshift({
    title: '#',
    width: '1%',
    key: 'index',
    customRender: ({index}) => {
        return ++index;
    },
});

if (props.actionEdit || props.actionOnRow || props.actionContextOnRow) {
    columns.push({
        title: translate('common.columns.action'),
        key: 'action',
        fixed: 'right',
        width: '10%',
    });
    //TODO count action and change width
}

const defaultSearchData = {
    page: 1,
    limit: 10
};

const searchData = ref(cloneObject(defaultSearchData));
const selectedRow = ref([]);
const dataTable = ref({});

//TODO need refactor
const setValueTypeBeforeFetchData = () => {
    props.advancedSearchInput.forEach(field => {
        const fieldValue = searchData.value[field.key]
        // Chuyển đổi thành mảng nếu là trường đa giá trị và không phải là mảng
        if (field.multiple && !Array.isArray(fieldValue) && fieldValue) {
            searchData.value[field.key] = [fieldValue];
        }

        // Chuyển đổi giá trị thành số nếu có kiểu dữ liệu là 'number'
        if (field.valueType === 'number') {
            if (Array.isArray(fieldValue)) {

                fieldValue.forEach((key) => {
                    if (Number(searchData.value[key])) {
                        searchData.value[key] = Number(searchData.value[key]);
                    }
                });
            } else if (!Array.isArray(fieldValue)) {
                if (typeof field.key === 'object') {
                    Object.keys(field.key).forEach((key) => {
                        if (Number(searchData.value[field.key[key]])) {
                            searchData.value[field.key[key]] = Number(searchData.value[field.key[key]]);
                        }
                    });
                } else if (fieldValue) {
                    searchData.value[field.key] = Number(fieldValue);
                }

            } else {
                // Chuyển đổi từng phần tử trong mảng thành số nếu có thể
                searchData.value[field.key] = searchData.value[field.key].map(element =>
                    !isNaN(Number(element)) ? Number(element) : element
                );
            }
        }

    });
};

const fetchData = async () => {
    //Clean searchData, parse param to string, remove undefined/null values
    //TODO fix
    // router.push({
    //     query: Object.fromEntries(
    //         Object.entries(searchData.value).filter(([_, v]) => v !== undefined && v !== null)
    //             .map(([k, v]) => [k, String(v)])
    //     )
    // });

    router.push({
        query: {
            ...searchData.value,
            _t: Date.now()
        }
    });

    const dataSource = await props.fetchData(searchData.value);

    if (!dataSource) {
        const defaultSearch = cloneObject(defaultSearchData);
        dataTable.value.current_page = defaultSearch.page;
        dataTable.value.per_page = defaultSearch.limit;
        dataTable.value.total = 0;
    } else {
        dataTable.value = {
            ...dataSource,
            data: dataSource.data.map(item => ({...item, key: item.id}))
        };
    }
}

const firstFetchData = () => {
    const routeQuery = router.currentRoute.value.query;
    if (!isEmptyObject(routeQuery)) {
        searchData.value = routeQuery;
    }
    setValueTypeBeforeFetchData();
    fetchData();
}

const appendSearchData = (data) => {
    searchData.value = {
        ...searchData.value,
        ...data
    };
}

firstFetchData();

defineExpose({
    fetchData,
    appendSearchData
});

</script>
