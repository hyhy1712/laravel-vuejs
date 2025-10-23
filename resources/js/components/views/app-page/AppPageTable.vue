<template>
    <a-card class="mt-3 mt-sm-0">
        <a-table
            :columns="columns"
            :data-source="dataTable.data ?? []"
            :pagination="false"
            :scroll="tableScroll"
            :row-selection="{ selectedRowKeys: selectedRow, onChange: onSelectRow, columnWidth: '1%' }"
            size="middle"
        >
            <template #bodyCell="{ column, record }">
                <template v-if="column.key === 'action'">
                    <template v-if="actionEdit">
                        <a-button shape="circle" class="me-1"
                                  @click="handleActionEdit(record)">
                            <template #icon>
                                <img src="@assets/images/icon/edit.svg" alt="" style="width:18px">
                            </template>
                        </a-button>
                    </template>
                    <template v-if="hasActionContextOnRow(record)">
                        <a-button shape="circle" class="me-1" v-for="(action,index) in actionContextOnRow(record)"
                                  :key="index" @click="handleActionContextOnRow(action)">
                            <template #icon>
                                <img :src="action.icon" alt="" style="width:18px">
                            </template>
                        </a-button>
                    </template>
                    <template v-if="hasActionOnRow(record)">
                        <a-dropdown :trigger="['click']">
                            <template #overlay @click.prevent>
                                <a-menu>
                                    <a-menu-item v-for="(action,index) in actionOnRow(record)" :key="index"
                                                 @click="handleActionOnRow(action)">
                                        {{ action.label }}
                                    </a-menu-item>
                                </a-menu>
                            </template>
                            <a-button shape="circle">
                                <img src="@assets/images/icon/otheraction.svg" alt="">
                            </a-button>
                        </a-dropdown>
                    </template>
                </template>
            </template>
        </a-table>
        <div class="mt-4 d-flex flex-row-reverse me-2 mb-2">
            <a-pagination
                v-model:current="dataTable.current_page"
                v-model:page-size="dataTable.per_page"
                :total="dataTable.total"
                :show-total="(total, range) => `${range[0]}-${range[1]} of ${total} items`"
                @change="onChangePagination"
            />
        </div>
    </a-card>
</template>

<script setup>

import {ref, defineProps, defineExpose, defineModel} from "vue";
import {isEmptyObject, translate, cloneObject} from "@/helpers/commonHelper.js";
import router from "@/router/index.js";
import {modalConfirm} from "@/helpers/modalHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";

const props = defineProps({
    columns: {
        type: Array,
        default: []
    },
    dataTable: {
        type: Object,
        default: {}
    },
    actionEdit: {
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
    fetchData: {
        type: Function,
        required: true
    },
    tableScroll: {
        type: Object
    },
});

const selectedRow = defineModel('selectedRow');
const searchData = defineModel('searchData');

const onSelectRow = selectedRowKeys => {
    selectedRow.value = selectedRowKeys;
};

const handleActionEdit = (record) => {
    props.actionEdit({id: record.id, record: record, pageParams: searchData.value});
}

const hasActionOnRow = (record) => {
    return typeof props.actionOnRow === 'function' && Array.isArray(props.actionOnRow(record)) && props.actionOnRow(record).length > 0;
}

const hasActionContextOnRow = (record) => {
    return typeof props.actionContextOnRow === 'function' && Array.isArray(props.actionContextOnRow(record)) && props.actionContextOnRow(record).length > 0;
}

const handleActionOnRow = (action) => {
    modalConfirm(
        translate('modals.common.title'),
        translate('modals.common.description'),
        async () => {
            const response = await action.onAction();
            if (action.onSuccess(response)) {
                messageSuccess(action.successMessage ?? translate('modals.common.messages.success'));
                props.fetchData();
                return;
            }
            messageError(action.failMessage ?? translate('modals.common.messages.error'));
        });
};

const handleActionContextOnRow = (action) => {
    handleActionOnRow(action);
}

const onChangePagination = (currentPage, pageSize) => {
    searchData.value.page = currentPage;
    searchData.value.limit = pageSize;
    props.fetchData();
};

</script>

<style lang="scss" scoped>
:deep(.ant-pagination li) {
    margin-top: 5px;
}
</style>

