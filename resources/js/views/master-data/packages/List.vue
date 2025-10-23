<template>
    <div>
        <app-page
            ref="refAppPage"
            :page-title="$t('packages.title')"
            :advanced-search-input="advancedSearchInput"
            :columns="columns"
            :fetch-data="fetchData" :action-add="hasPermissionCreate ? actionAdd : null"
            :action-edit="hasPermissionEdit ? actionEdit : null"
            :action-on-row="(hasPermissionActivate || hasPermissionDeactivate) ? actionOnRow : null">
        </app-page>
    </div>
    <create-package v-if="openModalCreate" v-model:open-modal-form="openModalCreate" @close="handleModalClose"/>

    <edit-package v-if="openModalEdit" v-model:open-modal-form="openModalEdit" @close="handleModalClose"
                  :package-id="editingPackageId"/>
</template>

<script lang="jsx" setup>
import {ref} from 'vue';
import AppPage from "@/components/views/AppPage.vue";
import {
    convertConstantToDataSelect,
    translate,
    formatToVietnameseCurrency
} from "@/helpers/commonHelper";
import {hasPermissions} from "@/helpers/authHelper";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import PermissionConstant from "@/constants/permissionConstant";
import CommonConstant from "@/constants/commonConstant.js";
import CreatePackage from "@/views/master-data/packages/Create.vue";
import EditPackage from "@/views/master-data/packages/Edit.vue";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import PackageServices from "@/services/product/packageServices.js";

const openModalCreate = ref(false);
const openModalEdit = ref(false);
const editingPackageId = ref(null);
const advancedSearchInput = [
    {
        type: 'select',
        key: 'is_active',
        name: translate('packages.columns.is_active'),
        options: convertConstantToDataSelect(CommonConstant.PACKAGE_STATUS),
        valueType: "number",
        default_value: CommonConstant.PACKAGE_STATUS_ACTIVE
    },
    {
        type: 'entity-select',
        key: 'type',
        entity: EntitySelectConstant.CATEGORY,
        name: translate('packages.columns.type'),
        valueType: 'number'
    },
    {
        type: 'number',
        key: 'price',
        name: translate('packages.columns.price'),
    },
    {
        type: 'number',
        key: 'day',
        name: translate('packages.columns.day')
    },
    {
        type: 'date',
        key: 'start_time',
        name: translate('packages.columns.start_time')
    },
    {
        type: 'date',
        key: 'end_time',
        name: translate('packages.columns.end_time')
    },
    {
        type: 'date',
        key: 'created_at',
        name: translate('packages.columns.created_at')
    },
    {
        type: 'date',
        key: 'updated_at',
        name: translate('packages.columns.updated_at')
    }
];
const columns = [
    {
        title: translate('packages.columns.name'),
        width: 8,
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: translate('packages.columns.type'),
        width: 6,
        dataIndex: 'type',
        key: 'type',
        customRender: ({text, record}) => {
            if(record.category) {
                return <p>{record.category.name ?? ''}</p>;
            }
            return '';
        },
    },
    {
        title: translate('packages.columns.is_active'),
        width: 3,
        dataIndex: 'is_active',
        key: 'is_active',
        customRender: ({text}) => {
            if (text === CommonConstant.PACKAGE_STATUS_INACTIVE) {
                return <a-tag color="default">{translate('packages.column_values.is_active.false')}</a-tag>;
            } else if (text === CommonConstant.PACKAGE_STATUS_ACTIVE) {
                return <a-tag color="processing">{translate('packages.column_values.is_active.true')}</a-tag>;
            }
        },
    },
    {
        title: translate('packages.columns.price'),
        width: 3,
        dataIndex: 'price',
        key: 'price',
        customRender: ({text, record, index}) => {
            const price = record.price ? formatToVietnameseCurrency(record.price) : formatToVietnameseCurrency(0);
            return (
                <div title={price}>
                    <p>{price}</p>
                </div>
            );
        }
    },
    {
        title: translate('packages.columns.day'),
        width: 3,
        dataIndex: 'day',
        key: 'day',
    },
    {
        title: translate('packages.columns.created_at'),
        width: 5,
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: translate('packages.columns.updated_at'),
        width: 5,
        dataIndex: 'updated_at',
        key: 'updated_at',
    }
];
const hasPermissionCreate = hasPermissions(PermissionConstant.PACKAGES_CREATE);
const hasPermissionEdit = hasPermissions(PermissionConstant.PACKAGES_EDIT);
const hasPermissionActivate = hasPermissions(PermissionConstant.PACKAGES_ACTIVATE);
const hasPermissionDeactivate = hasPermissions(PermissionConstant.PACKAGES_DEACTIVATE);
const packageServices = new PackageServices();
const refAppPage = ref(null);

const fetchData = (params) => {
    return packageServices.getList(params);
}
// Action add packages
const actionAdd = () => {
    openModalCreate.value = true;
}
const handleModalClose = () => {
    openModalCreate.value = false;
    openModalEdit.value = false;
    refAppPage.value?.fetchData();
}
// Action edit packages
const actionEdit = ({id}) => {
    editingPackageId.value = id;
    openModalEdit.value = true;
};
const actionOnRow = (record) => {
    let actions = [];

    if (record.is_active === CommonConstant.PACKAGE_STATUS_INACTIVE && hasPermissionActivate) {
        actions.push({
            label: translate('packages.other_actions.activate'),
            onAction: () => {
                return packageServices.activate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    } else if (record.is_active === CommonConstant.PACKAGE_STATUS_ACTIVE && hasPermissionDeactivate) {
        actions.push({
            label: translate('packages.other_actions.deactivate'),
            onAction: () => {
                return packageServices.deactivate(record.id);
            },
            onSuccess: (response) => {
                return isSuccessRequest(response);
            }
        });
    }

    return actions;
}
</script>
