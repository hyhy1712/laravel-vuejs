<template>
    <div>
        <app-page
            :page-title="$t('group.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData"
            :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
        >
        </app-page>
    </div>
</template>

<script lang="jsx" setup>

import AppPage from "@/components/views/AppPage.vue";
import {translate, convertConstantToDataSelect, convertConstantObjectToDataSelect} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import router from "@/router/index.js";
import GroupService from "@/services/groupService.js";
import CommonConstant from "@/constants/commonConstant.js";
import GroupsConstant from "@/constants/groupsConstant.js";

const groupService = new GroupService();
const advancedSearchInput = [
    {
        type: 'select',
        key: 'status',
        name: translate('group.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.GROUP_STATUS),
        valueType: "number",
        default_value: CommonConstant.GROUP_STATUS_ACTIVE
    },
    {
        type: 'select',
        key: 'business_unit_type',
        name: translate('group.columns.business_unit_type'),
        options: convertConstantObjectToDataSelect(GroupsConstant.BUSINESS_UNIT_TYPE, "String"),
        valueType: "number"
    },
    {
        type: 'date',
        key: 'created_at',
        name: translate('group.columns.created_at')
    },
    {
        type: 'date',
        key: 'updated_at',
        name: translate('group.columns.updated_at')
    },
];
const columns = [
    {
        title: translate('group.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('group.columns.business_unit_type'),
        width: 5,
        dataIndex: 'business_unit_type',
        key: 'business_unit_type',
        customRender: ({text}) => {
            if (GroupsConstant.BUSINESS_UNIT_TYPE[text]) {
                return <a-tag>{GroupsConstant.BUSINESS_UNIT_TYPE[text]}</a-tag>;
            }
        },
    },
    {
        title: translate('group.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({text}) => {
            if (text === CommonConstant.GROUP_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('group.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.GROUP_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('group.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('group.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('group.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];

const hasPermissionCreate = hasPermissions(PermissionConstant.GROUP_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.GROUP_EDIT);

const fetchData = (params) => {
    return groupService.getList(params);
}
//Action
const actionAdd = () => {
    router.push({name: RouteNameConstant.GROUP_CREATE});
}
const actionEdit = ({id}) => {
    router.push({name: RouteNameConstant.GROUP_EDIT, params: {id: id}});
}
</script>
