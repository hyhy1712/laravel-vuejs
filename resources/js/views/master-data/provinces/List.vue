<template>
    <div>
        <app-page
            ref="refAppPage"
            :page-title="$t('province.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData"
            :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
            :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null"
        >
        </app-page>
    </div>
    <create-province v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>
    <edit-province
        v-if="openModalEdit"
        v-model:open-modal-form="openModalEdit"
        @close="handleModalClose"
        :province-id="editingProvinceId"
    />
</template>

<script lang="jsx" setup>
import {ref} from 'vue';
import AppPage from "@/components/views/AppPage.vue";
import {convertConstantToDataSelect, translate} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import CommonConstant from "@/constants/commonConstant.js";
import ProvinceService from "@/services/address/provinceService.js";
import CreateProvince from "@/views/master-data/provinces/Create.vue";
import EditProvince from "@/views/master-data/provinces/Edit.vue";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingProvinceId = ref(null);
const provinceService = new ProvinceService();
const refAppPage = ref(null);

const advancedSearchInput = [
    {
        type: 'select',
        key: 'status',
        name: translate('province.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.PROVINCE_STATUS),
        valueType: "number",
        default_value: CommonConstant.PROVINCE_STATUS_ACTIVE
    },
];
const columns = [
    {
        title: translate('province.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('province.columns.code'),
        width: 5,
        key: 'type',
        dataIndex: 'type'
    },
    {
        title: translate('province.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === CommonConstant.PROVINCE_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('province.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.PROVINCE_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('province.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('province.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('province.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];

const hasPermissionCreate = hasPermissions(PermissionConstant.PROVINCE_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.PROVINCE_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.PROVINCE_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.PROVINCE_DEACTIVATE);

const fetchData = (params) => {
    return provinceService.getList(params);
}

//Action  add Province
const actionAdd = () => {
    openModalCreate.value = true;
}
const handleModalClose = () => {
    openModalCreate.value = false;
    openModalEdit.value = false;
    refAppPage.value?.fetchData();
}

//Action edit Province
const actionEdit = ({id}) => {
    editingProvinceId.value = id;
    openModalEdit.value = true;
};

//Action active and deactive status
const actionOnRow = (record) => {
    let actions = [];

    if (record.status === CommonConstant.PROVINCE_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('province.other_actions.activate'),
            onAction: () => {
                return provinceService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.status === CommonConstant.PROVINCE_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('province.other_actions.deactivate'),
            onAction: () => {
                return provinceService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}

</script>
