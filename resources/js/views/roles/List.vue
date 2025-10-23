<template>
    <app-page
        :page-title="$t('role.title')"
        :advanced-search-input="advancedSearchInput"
        :columns="columns"
        :fetch-data="fetchData"
        :action-add="hasPermissionCreate ? actionAdd : null"
        :action-edit="hasPermissionEdit ? actionEdit : null"
        :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null"
    >
    </app-page>
</template>

<script lang="jsx" setup>

import RoleService from "@/services/system/roleService.js";
import AppPage from "@/components/views/AppPage.vue";
import {translate} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import router from "@/router/index.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";

const roleService = new RoleService();

const advancedSearchInput = [
    {
        type: 'text',
        key: 'name',
        name: translate('role.columns.name')
    },
    {
        type: 'text',
        key: 'display_name',
        name: translate('role.columns.display_name')
    }
];

const columns = [
    {
        title: translate('role.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('role.columns.display_name'),
        width: 5,
        dataIndex: 'display_name',
        key: 'display_name',
    },
    {
        title: translate('role.columns.description'),
        width: 5,
        dataIndex: 'description',
        key: 'description',
    },
    {
        title: translate('role.columns.is_active'),
        width: 5,
        dataIndex: 'is_active',
        key: 'is_active',
        customRender: ({text}) => {
            if (text === RoleService.DEACTIVATE) {
                return <a-tag color="default">{translate('role.column_values.is_active.false')}</a-tag>;
            } else if (text === RoleService.ACTIVE) {
                return <a-tag color="processing">{translate('role.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('role.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('role.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];

const hasPermissionCreate = hasPermissions(PermissionConstant.ROLE_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.ROLE_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.ROLE_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.ROLE_DEACTIVATE);

const fetchData = (params) => {
    return roleService.getList(params);
}

const actionAdd = () => {
    router.push({name: RouteNameConstant.ROLE_CREATE});
}

const actionEdit = ({id}) => {
    router.push({name: RouteNameConstant.ROLE_EDIT, params: {id: id}});
}

const actionOnRow = (record) => {
    let actions = [];

    if (record.is_active === roleService.DEACTIVATE && hasPermissionActivate) {
        actions.push({
            label: translate('role.action_on_row.activate'),
            onAction: () => {
                return roleService.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.is_active === roleService.ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('role.action_on_row.deactivate'),
            onAction: () => {
                return roleService.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}

</script>
