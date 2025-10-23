<template>
    <div>
        <app-page
            ref="refAppPage"
            :page-title="$t('district.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData"
            :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
            :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null"
        >
        </app-page>
    </div>
    <create-district v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>
    <edit-district
        v-if="openModalEdit"
        v-model:open-modal-form="openModalEdit"
        @close="handleModalClose"
        :district-id="editingDistrictId"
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
import CreateDistrict from "@/views/master-data/districts/Create.vue";
import EditDistrict from "@/views/master-data/districts/Edit.vue";
import DistrictService from "@/services/address/districtService.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingDistrictId = ref(null);
const refAppPage = ref(null);

const hasPermissionCreate = hasPermissions(PermissionConstant.DISTRICT_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.DISTRICT_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.DISTRICT_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.DISTRICT_DEACTIVATE);
const advancedSearchInput = [
    {
        type: 'select',
        key: 'status',
        name: translate('district.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.DISTRICT_STATUS),
        valueType: "number",
        default_value: CommonConstant.DISTRICT_STATUS_ACTIVE
    },
    {
        type: 'entity-select',
        key: 'province_id',
        entity: EntitySelectConstant.PROVINCE,
        name: translate('district.columns.province'),
        valueType: 'number'
    },
];
const columns = [
    {
        title: translate('district.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('district.columns.code'),
        width: 5,
        key: 'type',
        dataIndex: 'type'
    },
    {
        title: translate('district.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === CommonConstant.DISTRICT_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('district.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.DISTRICT_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('district.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('district.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('district.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];

const districtService = new DistrictService();

const fetchData = (params) => {
    return districtService.getList(params);
}

// Action add District
const actionAdd = () => {
    openModalCreate.value = true;
}
const handleModalClose = () => {
    openModalCreate.value = false;
    refAppPage.value?.fetchData();
}

// Action edit District
const actionEdit = ({id}) => {
    editingDistrictId.value = id;
    openModalEdit.value = true;
};

const actionOnRow = (record) => {
    let actions = [];

    if (record.status === CommonConstant.DISTRICT_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('district.other_actions.activate'),
            onAction: () => {
                return districtService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.status === CommonConstant.DISTRICT_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('district.other_actions.deactivate'),
            onAction: () => {
                return districtService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}
</script>
