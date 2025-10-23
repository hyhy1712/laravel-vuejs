<template>
    <app-page
        ref="appPageRef"
        :page-title="$t('ai.analysis.task.title')"
        :advanced-search-input="advancedSearchInput"
        :columns="columns"
        :fetch-data="fetchData"
        :action-context-on-row="actionContextOnRow"
        :click-import="hasPermissionImport ? clickImport : null"
    >
    </app-page>
    <import v-model:open="openModalImport" @reloadData="appPageRef.fetchData()"></import>
</template>

<script lang="jsx" setup>

import {ref} from "vue";
import AppPage from "@/components/views/AppPage.vue";
import {convertConstantToDataSelect, translate} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import AiAnalysisTaskService from "@/services/ai/aiAnalysisTaskService.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import Import from "@/views/ai/analysis/task/modals/Import.vue";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import CloudDownloadIcon from '@assets/images/icon/cloud-download.svg';

const openModalImport = ref(false);
const appPageRef = ref();

const aiAnalysisService = new AiAnalysisTaskService();

const advancedSearchInput = [
    {
        type: 'range-picker',
        key: 'created_at',
        name: translate('ai.analysis.task.columns.created_at')
    },
    {
        type: 'entity-select',
        key: 'created_by',
        name: translate('ai.analysis.task.columns.created_by'),
        entity: EntitySelectConstant.SEARCH_USER,
        size: 'middle',
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'problem_id',
        name: translate('ai.analysis.task.columns.problem_id'),
        entity: EntitySelectConstant.AI_ANALYSIS_PROBLEM,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'status',
        name: translate('ai.analysis.task.columns.status'),
        options: convertConstantToDataSelect(AiAnalysisTaskService.STATUS)
    }
];

const columns = [
    {
        title: translate('ai.analysis.task.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('ai.analysis.task.columns.problem_id'),
        width: 5,
        dataIndex: ['problem', 'name'],
        key: 'problem'
    },
    {
        title: translate('ai.analysis.task.columns.created_by'),
        width: '10%',
        dataIndex: ['created_by', 'username'],
        key: 'created_by',
    },
    {
        title: translate('ai.analysis.task.columns.created_at'),
        width: '10%',
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('ai.analysis.task.columns.results'),
        width: '10%',
        key: 'results',
        customRender: ({record}) => {
            return `${record.done_results}/${record.total_results}`;
        },
    },
    {
        title: translate('ai.analysis.task.columns.status'),
        width: '10%',
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === AiAnalysisTaskService.STATUS_PROCESSING) {
                return <a-tag color="processing">{translate('ai.analysis.task.column_values.status.processing')}</a-tag>;
            } else if (text === AiAnalysisTaskService.STATUS_DONE) {
                return <a-tag color="success">{translate('ai.analysis.task.column_values.status.done')}</a-tag>;
            }
        },
    },
];

const actionContextOnRow = (record) => {
    const actions = [];

    if (hasPermissionExport) {
        actions.push(
            {
                icon: CloudDownloadIcon,
                onAction: () => {
                    return aiAnalysisService.export(record.id);
                },
                onSuccess: (response) => {
                    return isSuccessRequest(response);
                },
                successMessage: translate('ai.analysis.task.messages.export.success'),
                failMessage: translate('ai.analysis.task.messages.export.fail')
            }
        );
    }

    return actions;
}

const hasPermissionImport = hasPermissions(PermissionConstant.AI_ANALYSIS_TASK_IMPORT);
const hasPermissionExport = hasPermissions(PermissionConstant.AI_ANALYSIS_TASK_EXPORT);

const fetchData = (params) => {
    return aiAnalysisService.getList(params);
}

const clickImport = () => {
    openModalImport.value = true;
}

</script>
