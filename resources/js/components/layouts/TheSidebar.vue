<template>
    <div id="sidebar">
        <a-menu
            v-model:openKeys="openKeys"
            v-model:selectedKeys="selectedKeys"
            style="width: 100%"
            mode="vertical"
            @click="handleClick"
            theme="dark"
        >
            <menuRecursive :tree="menu"></menuRecursive>
        </a-menu>
    </div>
</template>

<script setup>
import router from "@/router/index.js";
import {translate} from "@/helpers/commonHelper.js";
import {authStore} from "@/stores/authStore.js";
import {menuStore} from "@/stores/menuStore.js";
import MenuRecursive from "@/components/layouts/MenuRecursive.vue";
import {storeToRefs} from "pinia";
import permissionConstant from "@/constants/permissionConstant.js";
import routeNameConstant from "@/constants/routeNameConstant.js";
import SidebarKeyConstant from "@/constants/sidebarKeyConstant.js";
import {useRoute} from "vue-router";

const route = useRoute();
const currentUser = authStore();

const menu = [
    {
        name: translate('sidebar.dashboard'),
        isVisible: currentUser.hasPermissions(permissionConstant.DASHBOARD_VIEW),
        route: routeNameConstant.DASHBOARD,
        sidebarKey: SidebarKeyConstant.DASHBOARD,
        icon: 'dashboard'
    },
    {
        name: translate('sidebar.orders'),
        children: [
            {
                name: translate('sidebar.orders'),
                isVisible: currentUser.hasPermissions(permissionConstant.ORDER_VIEW),
                route: routeNameConstant.ORDER_VIEW,
                sidebarKey: SidebarKeyConstant.ORDER,
            },
            {
                name: translate('sidebar.delivery-note'),
                isVisible: currentUser.hasPermissions(permissionConstant.DASHBOARD_VIEW),
                route: routeNameConstant.DELIVERY_NOTE_VIEW,
                sidebarKey: SidebarKeyConstant.DELIVERY_NOTE,
            }
        ],
        isVisible: currentUser.hasPermissions(permissionConstant.ORDER_VIEW),
        icon: 'order'
    },
    {
        name: translate('sidebar.ai'),
        children: [
            {
                name: translate('sidebar.ai_analysis'),
                isVisible: currentUser.hasPermissions(permissionConstant.AI_ANALYSIS_TASK_VIEW),
                route: routeNameConstant.AI_ANALYSIS_TASK_VIEW,
                sidebarKey: SidebarKeyConstant.AI
            }
        ],
        isVisible: currentUser.hasAnyPermission([
            permissionConstant.AI_ANALYSIS_TASK_VIEW,
        ]),
        icon: 'ai'
    },
    {
        name: translate('sidebar.admin'),
        children: [
            {
                name: translate('sidebar.master-data'),
                isVisible: currentUser.hasAnyPermission(permissionConstant.MASTER_DATA_VIEW),
                route: routeNameConstant.MASTER_DATA_VIEW,
                sidebarKey: SidebarKeyConstant.MASTER_DATA,
            },
            {
                name: translate('sidebar.role'),
                isVisible: currentUser.hasPermissions(permissionConstant.ROLE_VIEW),
                route: routeNameConstant.ROLE_VIEW,
                sidebarKey: SidebarKeyConstant.ROLE,
            },
            {
                name: translate('sidebar.user'),
                isVisible: currentUser.hasPermissions(permissionConstant.USER_VIEW),
                route: routeNameConstant.USER_VIEW,
                sidebarKey: SidebarKeyConstant.USER,
            },
            {
                name: translate('sidebar.group'),
                isVisible: currentUser.hasPermissions(permissionConstant.GROUP_VIEW),
                route: routeNameConstant.GROUP_VIEW,
                sidebarKey: SidebarKeyConstant.GROUP,
            }
        ],
        isVisible: currentUser.hasAnyPermission([
            permissionConstant.USER_VIEW,
            permissionConstant.ROLE_VIEW,
            ...permissionConstant.MASTER_DATA_VIEW
        ]),
        icon: 'system'
    }
];

const handleClick = menuInfo => {
    let routeName = menuInfo.item.to;
    if (route.name === routeName){
        router.go(0);
    }
    router.push({name: routeName});
};
const {selectedKeys, openKeys} = storeToRefs(menuStore())

</script>

<style lang="scss" scoped>

#sidebar {
    :deep(ul.ant-menu) {
        background: var(--sidebar-color);
        border-right: revert;
    }

    :deep(.ant-menu-item),
    :deep(.ant-menu-submenu .ant-menu-submenu-title){
        display: flex;
        align-items: center;
    }

    :deep(.ant-menu-item),
    :deep(.ant-menu-submenu-title),
    :deep(.ant-menu-submenu-arrow) {
        color: #fff;
        font-weight: bold;
    }

    :deep(.ant-menu-item-active),
    :deep(.ant-menu-submenu-active .ant-menu-submenu-title) {
        background: var(--hover-button);
    }

    :deep(.ant-menu-submenu-selected .ant-menu-submenu-title) {
        background-color: var(--hover-button);
    }

    :deep(.ant-menu-item-selected),
    :deep(.ant-menu-submenu-selected > .ant-menu-submenu-title),
    :deep(.ant-menu-submenu-selected .ant-menu-submenu-arrow) {
        background: var(--hover-button);
    }

    :deep(.ant-menu-item),
    :deep(.ant-menu-submenu),
    :deep(.ant-menu-submenu-title) {
    }

    :deep(.ant-menu.ant-menu-inline-collapsed > .ant-menu-item) {
        padding: 0 calc(50% - 20px / 2);
    }

    :deep(.ant-menu-vertical .ant-menu-submenu-title) {
        margin-bottom: 0px;
    }

    :deep(.ant-menu-title-content) {
        font-weight: 600 !important;
    }
}

</style>
