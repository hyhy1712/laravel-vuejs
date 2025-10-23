<template>
    <div>
        <app-page ref="refAppPage"
                  :page-title="$t('campaigns.title')"
                  :advanced-search-input="advancedSearchInput"
                  :columns="columns"
                  :fetch-data="fetchData" :action-add="hasPermissionCreate ? actionAdd : null"
                  :action-edit="hasPermissionEdit ? actionEdit : null"
                  :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null"
        >
        </app-page>
    </div>
    <create-campaign v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>

    <edit-campaign v-if="openModalEdit" v-model:open-modal-form="openModalEdit" @close="handleModalClose"
                   :campaign-id="editingCampaignId"/>
</template>

<script lang="jsx" setup>
import {ref} from 'vue';
import AppPage from "@/components/views/AppPage.vue";
import {convertConstantToDataSelect, translate, convertConstantObjectToDataSelect} from "@/helpers/commonHelper";
import {hasPermissions} from "@/helpers/authHelper";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import PermissionConstant from "@/constants/permissionConstant";
import CampaignsConstant from "@/constants/campaignsConstant.js";
import CommonConstant from "@/constants/commonConstant.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import CreateCampaign from "@/views/master-data/campaigns/Create.vue";
import EditCampaign from "@/views/master-data/campaigns/Edit.vue";
import CampaignService from "@/services/campaign/campaignService.js";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingCampaignId = ref(null);
const refAppPage = ref(null);
const advancedSearchInput = [
    {
        type: 'select',
        key: 'is_active',
        name: translate('campaigns.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.CAMPAIGN_STATUS),
        valueType: "number",
        default_value: CommonConstant.CAMPAIGN_STATUS_ACTIVE
    },
    {
        type: 'date',
        key: 'created_at',
        name: translate('campaigns.columns.created_at')
    },
    {
        type: 'date',
        key: 'updated_at',
        name: translate('campaigns.columns.updated_at')
    },

    {
        type: 'entity-select',
        key: 'source_type',
        entity: EntitySelectConstant.CAMPAIGN_ATTRIBUTE,
        name: translate('campaigns.columns.source_type'),
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'type',
        name: translate('campaigns.columns.type'),
        options: convertConstantObjectToDataSelect(CampaignsConstant.TYPE),
        valueType: "number",
        default_value: CommonConstant.ONLINE
    },
];
const columns = [
    {
        title: translate('campaigns.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('campaigns.columns.code'),
        width: 5,
        key: 'code',
        dataIndex: 'code'
    },
    {
        title: translate('campaigns.columns.status'),
        width: 5,
        dataIndex: 'is_active',
        key: 'is_active',
        customRender: ({text}) => {
            if (text === CommonConstant.CAMPAIGN_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('campaigns.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.CAMPAIGN_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('campaigns.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('campaigns.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('campaigns.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];
const hasPermissionCreate = hasPermissions(PermissionConstant.CAMPAIGN_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.CAMPAIGN_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.CAMPAIGN_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.CAMPAIGN_DEACTIVATE);
const campaignService = new CampaignService();

const fetchData = (params) => {
    return campaignService.getList(params);
}

// Action add campaign
const actionAdd = () => {
    openModalCreate.value = true;
}
const handleModalClose = () => {
    openModalCreate.value = false;
    openModalEdit.value = false;
    refAppPage.value?.fetchData();
}

// Action edit campaign
const actionEdit = ({id}) => {
    editingCampaignId.value = id;
    openModalEdit.value = true;
};
const actionOnRow = (record) => {
    let actions = [];

    if (record.is_active === CommonConstant.CAMPAIGN_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('campaigns.other_actions.activate'),
            onAction: () => {
                return campaignService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.is_active === CommonConstant.CAMPAIGN_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('campaigns.other_actions.deactivate'),
            onAction: () => {
                return campaignService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}
</script>
