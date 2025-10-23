<template>
    <div>
        <app-page
            :page-title="$t('user.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData"
            :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
            :action-import="hasPermissionImport ? actionImport : null"
            :action-export="hasPermissionExport ? actionExport : null"
            :action-bulk="actionBulk"
        >
        </app-page>
    </div>
</template>

<script lang="jsx" setup>

import AppPage from "@/components/views/AppPage.vue";
import {translate, convertConstantToDataSelect} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import router from "@/router/index.js";
import UserService from "@/services/system/userService.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import CommonConstant from "@/constants/commonConstant.js";

const userService = new UserService();

const advancedSearchInput = [
    {
        type: 'text',
        key: 'name',
        name: translate('user.columns.name')
    },
    {
        type: 'text',
        key: 'username',
        name: translate('user.columns.username')
    },
    {
        type: 'number',
        key: 'gtc_extension',
        name: translate('user.columns.gtc_extension')
    },
    {
        type: 'select',
        key: 'call_center',
        name: translate('user.columns.call_center'),
        options: convertConstantToDataSelect(CommonConstant.CALL_CENTER),
        multiple:true,
    },
    {
        type: 'entity-select',
        multiple: true,
        entity: EntitySelectConstant.DEPARTMENT,
        key: 'department',
        name: translate('user.columns.department'),
    },
    {
        type: 'text',
        key: 'email',
        name: translate('user.columns.email')
    },
    {
        type: 'entity-select',
        multiple: true,
        entity: EntitySelectConstant.ROLE,
        key: 'role',
        name: translate('user.columns.role'),
    },
    {
        type: 'select',
        key: 'status',
        name: translate('user.columns.status'),
        options: convertConstantToDataSelect(CommonConstant.USER_STATUS)
    }
];

const columns = [
    {
        title: translate('user.columns.name'),
        width: 5,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('user.columns.username'),
        width: 5,
        dataIndex: 'username',
        key: 'username',
    },
    {
        title: translate('user.columns.department'),
        width: 5,
        dataIndex: 'groups',
        key: 'groups',
        customRender: ({record}) => {
            let department = "";
            record.groups.forEach(function (item) {
                department += `\n ${item.name}`;
            });
            return department;
        },
    },
    {
        title: translate('user.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('user.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];

const hasPermissionCreate = hasPermissions(PermissionConstant.USER_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.USER_EDIT);
const hasPermissionExport = hasPermissions(PermissionConstant.USER_EXPORT);
const hasPermissionImport = hasPermissions(PermissionConstant.USER_IMPORT);

const fetchData = (params) => {
    return userService.getList(params);
}

const actionAdd = () => {
    router.push({name: RouteNameConstant.USER_CREATE});
}

const actionEdit = ({id}) => {
    router.push({name: RouteNameConstant.USER_EDIT, params: {id: id}});
}

const actionExport = (params) => {
    return userService.export(params);
}

const actionImport = (params) => {
    return userService.import(params);
}

const actionBulk = [
    // {
    //     "label": "Kích hoạt",
    //     "onAction": ({ids}) => {
    //         console.log('kích hoạt', ids)
    //     },
    //     "onSuccess": (response) => {
    //         return true;
    //     }
    // },
    // {
    //     "label": "hủy Kích hoạt",
    //     "onAction": ({ids}) => {
    //         console.log('hủy kích hoạt', ids)
    //     },
    //     "onSuccess": (response) => {
    //         return true;
    //     }
    // }
];

</script>
