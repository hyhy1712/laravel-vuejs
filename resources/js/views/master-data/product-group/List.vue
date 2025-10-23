<template>
    <div>
        <app-page ref="refAppPage"
                  :page-title="$t('product-group.title')"
                  :advanced-search-input="advancedSearchInput"
                  :columns="columns"
                  :fetch-data="fetchData" :action-add="hasPermissionCreate ? actionAdd : null"
                  :action-edit="hasPermissionEdit ? actionEdit : null"
                  :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null">
        </app-page>
    </div>
    <create-product-group v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>
    <edit-product-group v-if="openModalEdit" v-model:open-modal-form="openModalEdit" @close="handleModalClose"
                        :productGroup-id="editingProductGroupId"/>
</template>

<script lang="jsx" setup>
import {ref} from 'vue';
import AppPage from "@/components/views/AppPage.vue";
import {convertConstantToDataSelect, translate} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import CommonConstant from "@/constants/commonConstant.js";

import CreateProductGroup from "@/views/master-data/product-group/Create.vue";
import EditProductGroup from "@/views/master-data/product-group/Edit.vue";
import ProductGroupService from "@/services/product/productGroupService.js";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingProductGroupId = ref(null);
const refAppPage = ref(null);
const advancedSearchInput = [
    {
        type: 'select',
        key: 'status',
        name: translate('product-group.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.PRODUCT_GROUP_STATUS),
        valueType: "number",
        default_value: CommonConstant.PRODUCT_GROUP_STATUS_ACTIVE
    },
    {
        type: 'date',
        key: 'created_at',
        name: translate('product-group.columns.created_at')
    },
    {
        type: 'date',
        key: 'updated_at',
        name: translate('product-group.columns.updated_at')
    },
];
const columns = [
    {
        title: translate('product-group.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('product-group.columns.code'),
        width: 5,
        dataIndex: 'code',
        key: 'code',
    },
    {
        title: translate('product-group.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === CommonConstant.PRODUCT_GROUP_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('product-group.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.PRODUCT_GROUP_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('product-group.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('product-group.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('product-group.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];
const hasPermissionCreate = hasPermissions(PermissionConstant.PRODUCT_GROUP_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.PRODUCT_GROUP_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.PRODUCT_GROUP_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.PRODUCT_GROUP_DEACTIVATE);
const productGroupService = new ProductGroupService();
const fetchData = (params) => {
    return productGroupService.getList(params);
}
// Action add product-group
const actionAdd = () => {
    openModalCreate.value = true;
}
const handleModalClose = () => {
    openModalCreate.value = false;
    openModalEdit.value = false;
    refAppPage.value?.fetchData();
}
// Action edit product-group
const actionEdit = ({id}) => {
    editingProductGroupId.value = id;
    openModalEdit.value = true;
};
const actionOnRow = (record) => {
    let actions = [];

    if (record.status === CommonConstant.PRODUCT_GROUP_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('product-group.other_actions.activate'),
            onAction: () => {
                return productGroupService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.status === CommonConstant.PRODUCT_GROUP_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('product-group.other_actions.deactivate'),
            onAction: () => {
                return productGroupService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}
</script>
