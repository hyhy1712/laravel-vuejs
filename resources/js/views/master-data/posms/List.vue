<template>
    <div>
        <app-page
            ref="refAppPage"
            :page-title="$t('posm.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData"
            :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
            :action-on-row="hasPermissionActivate || hasPermissionDeactivate ? actionOnRow : null"
        >
        </app-page>
    </div>
    <create-posm v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>
    <edit-posm
        v-if="openModalEdit"
        v-model:open-modal-form="openModalEdit"
        @close="handleModalClose"
        :posm-id="editingPosmId"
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
import CreatePosm from "@/views/master-data/posms/Create.vue";
import EditPosm from "@/views/master-data/posms/Edit.vue";
import PosmService from "@/services/product/posmService.js";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingPosmId = ref(null);
const refAppPage = ref(null);
const advancedSearchInput = [
    {
        type: 'select',
        key: 'status',
        name: translate('posm.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.POSM_STATUS),
        valueType: "number",
        default_value: CommonConstant.POSM_STATUS_ACTIVE
    },
    {
        type: 'text',
        key: 'bitrix_posm_id',
        name: translate('posm.columns.Bitrix_ID')
    },
];
const columns = [
    {
        title: translate('posm.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('posm.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === CommonConstant.POSM_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('posm.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.POSM_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('posm.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('posm.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('posm.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];
const hasPermissionCreate = hasPermissions(PermissionConstant.POSMS_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.POSMS_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.POSMS_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.POSMS_DEACTIVATE);

const posmService = new PosmService();

const fetchData = (params) => {
    return posmService.getList(params);
}

// Action add posm
const actionAdd = () => {
    openModalCreate.value = true;
}

// Action edit posm
const actionEdit = ({id}) => {
    editingPosmId.value = id;
    openModalEdit.value = true;
};

const handleModalClose = () => {
    openModalCreate.value = false;
    openModalEdit.value = false;
    refAppPage.value?.fetchData();
}

const actionOnRow = (record) => {
    let actions = [];

    if (record.status === CommonConstant.POSM_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('posm.other_actions.activate'),
            onAction: () => {
                return posmService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.status === CommonConstant.POSM_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('posm.other_actions.deactivate'),
            onAction: () => {
                return posmService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}
</script>
