<template>
    <div>
        <app-page
            ref="refAppPage"
            :page-title="$t('categories.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData"
            :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
            :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null"
        >
        </app-page>
    </div>
    <create-category v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>
    <edit-category v-if="openModalEdit" v-model:open-modal-form="openModalEdit" @close="handleModalClose"
                   :category-id="editingCategoryId"/>
</template>

<script lang="jsx" setup>
import {ref} from 'vue';
import AppPage from "@/components/views/AppPage.vue";
import {convertConstantToDataSelect, translate} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import CommonConstant from "@/constants/commonConstant.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import CreateCategory from "@/views/master-data/categories/Create.vue";
import EditCategory from "@/views/master-data/categories/Edit.vue";
import CategoryService from "@/services/categoryService.js";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingCategoryId = ref(null);
const refAppPage = ref(null);
const advancedSearchInput = [
    {
        type: 'select',
        key: 'status',
        name: translate('categories.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.CATEGORIES_STATUS),
        valueType: "number",
        default_value: CommonConstant.CATEGORIES_STATUS_ACTIVE
    },
    {
        type: 'date',
        key: 'created_at',
        name: translate('categories.columns.created_at')
    },
    {
        type: 'date',
        key: 'updated_at',
        name: translate('categories.columns.updated_at')
    },
];
const columns = [
    {
        title: translate('categories.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('categories.columns.code'),
        width: 5,
        dataIndex: 'code',
        key: 'code',
    },
    {
        title: translate('categories.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === CommonConstant.CATEGORIES_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('categories.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.CATEGORIES_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('categories.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('categories.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('categories.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];
const hasPermissionCreate = hasPermissions(PermissionConstant.CATEGORIES_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.CATEGORIES_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.CATEGORIES_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.CATEGORIES_DEACTIVATE);
const categoryService = new CategoryService();

const fetchData = (params) => {
    return categoryService.getList(params);
}
// Action add category
const actionAdd = () => {
    openModalCreate.value = true;
}
const handleModalClose = () => {
    openModalCreate.value = false;
    openModalEdit.value = false;
    refAppPage.value?.fetchData();
}
// Action edit category
const actionEdit = ({id}) => {
    editingCategoryId.value = id;
    openModalEdit.value = true;
};
const actionOnRow = (record) => {
    let actions = [];

    if (record.status === CommonConstant.CATEGORIES_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('categories.other_actions.activate'),
            onAction: () => {
                return categoryService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.status === CommonConstant.CATEGORIES_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('categories.other_actions.deactivate'),
            onAction: () => {
                return categoryService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}
</script>
