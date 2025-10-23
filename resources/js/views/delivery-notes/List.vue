<template>
    <app-page :page-title="$t('delivery_note.title')" :advanced-search-input="advancedSearchInput" :columns="columns"
        :fetch-data="fetchData" :action-edit="hasPermissionEdit ? actionEdit : null"
        :table-row-selection-actions="tableRowSelectionAction" :table-row-selected="tableRowSelected ?? []"/>
</template>

<script lang="jsx" setup>
import {ref} from "vue";
import AppPage from "@/components/views/AppPage.vue";
import { translate, convertConstantObjectToDataSelect } from "@/helpers/commonHelper.js";
import { hasPermissions } from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import router from "@/router/index.js";
import UserService from "@/services/system/userService.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import DeliveryNoteService from "@/services/order/deliveryNoteService.js";
import OrderStatusConstant from "@/constants/orderStatusConstant.js";
import moment from "moment";
import SelectAction from "@/constants/rowSelectionConstant.js";

const userService = new UserService();
const deliveryNoteService = new DeliveryNoteService();

const tableRowSelected = ref([]);

const advancedSearchInput = [
    {
        type: 'phone',
        key: 'phone',
        name: translate('delivery_note.phone')
    },
    {
        type: 'date',
        key: 'order_date',
        name: translate('delivery_note.columns.order_date')
    },
    {
        type: 'entity-select',
        key: 'user_care_id',
        multiple: true,
        entity: EntitySelectConstant.USER,
        name: translate('delivery_note.columns.user_care_id'),
        valueType: 'number'
    },
    {
        type: 'text',
        key: 'delivery_order_code',
        name: translate('delivery_note.columns.delivery_order_code')
    },
    {
        type: 'text',
        key: 'reference_code',
        name: translate('delivery_note.columns.reference_code')
    },
    {
        type: 'select',
        key: 'status',
        multiple: true,
        options: convertConstantObjectToDataSelect(OrderStatusConstant.ORDER_STATUS.STATUS),
        name: translate('delivery_note.columns.status'),
        valueType: 'number'
    }, {
        type: 'select-province-district',
        entity: EntitySelectConstant.PROVINCE_DISTRICT,
        key: {
            "province_id": "province_id",
            "district_id": "district_id"
        },
        classAdvancedFormItem: 'col-sm-7',
        styleAdded: '.province{ margin-right: 10%;}',
        groupField: true,
        valueType: 'number'
    }, {
        type: 'date',
        key: 'created_at',
        name: translate('delivery_note.columns.created_at'),
    }, {
        type: 'date',
        key: 'updated_at',
        name: translate('delivery_note.columns.updated_at'),
    },
    {
        type: 'entity-select',
        key: 'created_by',
        multiple: true,
        entity: EntitySelectConstant.USER,
        name: translate('delivery_note.columns.created_by'),
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'updated_by',
        multiple: true,
        entity: EntitySelectConstant.USER,
        name: translate('delivery_note.columns.updated_by'),
        valueType: 'number'
    }
];

const columns = [
    {
        title: translate('delivery_note.columns.customer_info'),
        width: 5,
        dataIndex: 'customer_info',
        key: 'customer_info',
        customRender: ({ text, record }) => (
            <div>
                <p title={record.name ?? ''}>
                    <b>{translate('delivery_note.full_name') ?? ''}: </b>{record.name ?? ''}
                </p>
                <p title={record.phone ?? ''}>
                    <b>{translate('delivery_note.phone') ?? ''}: </b>{record.phone ?? ''}
                </p>
            </div>
        )
    },
    {
        title: translate('delivery_note.columns.delivery_note_info'),
        width: 9,
        dataIndex: 'delivery_note_info',
        key: 'delivery_note_info',
        customRender: ({ text, record }) => (
            <div>
                <p title={record.delivery_order_code ?? ''}>
                    <b>{translate('delivery_note.columns.delivery_order_code') ?? ''}: </b>{record.delivery_order_code ?? ''}
                </p>
                <p title={OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD[record.payment_method] ?? ''}>
                    <b>{translate('delivery_note.columns.payment_method') ?? ''}: </b>{OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD[record.payment_method] ?? ''}
                </p>
                <p title={OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER[record.shipping_carrier] ?? ''}>
                    <b>{translate('delivery_note.columns.shipping_carrier') ?? ''}: </b>{OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER[record.shipping_carrier] ?? ''}
                </p>
            </div>
        )
    },
    {
        title: translate('delivery_note.columns.address'),
        width: 5,
        dataIndex: 'address',
        key: 'address',
        customRender: ({ text, record }) => (
            <div>
                <p title={record.province_info.name ?? ''}>
                    <b>{translate('delivery_note.columns.province') ?? ''}: </b>{record.province_info.name ?? ''}
                </p>
                <p title={record.district_info.name ?? ''}>
                    <b>{translate('delivery_note.columns.district') ?? ''}: </b>{record.district_info.name ?? ''}
                </p>
                <p title={record.address ?? ''}>
                    <b>{translate('delivery_note.columns.address') ?? ''}: </b>{record.address ?? ''}
                </p>
            </div>
        )
    },
    {
        title: translate('delivery_note.columns.date'),
        width: 5,
        dataIndex: 'date',
        key: 'date',
        customRender: ({ text, record }) => {
            const createdAt = moment(record.created_at).format('DD/MM/YYYY');
            const orderDate = moment(record.order_date).format('DD/MM/YYYY');
            return (
                <div>
                    <p title={createdAt ?? ''}>
                        <b>{translate('delivery_note.columns.created_at') ?? ''}: </b>{createdAt ?? ''}
                    </p>
                    <p title={orderDate ?? ''}>
                        <b>{translate('delivery_note.columns.order_date') ?? ''}: </b>{orderDate ?? ''}
                    </p>
                </div>
            );
        }
    },
    {
        title: translate('delivery_note.columns.status'),
        width: 5,
        dataIndex: 'status',
        key: 'status',
        customRender: ({ text, record }) => {
            let statusText = OrderStatusConstant.ORDER_STATUS.STATUS[record.status];
            return (
                <div>
                    <b>{statusText} </b>
                </div>
            );
        }
    }
];

// todo sửa lại quyền sau
const hasPermissionEdit = hasPermissions(PermissionConstant.USER_EDIT);

const fetchData = (params) => {
    return deliveryNoteService.getList(params);
};

const actionEdit = ({ id }) => {
    router.push({ name: RouteNameConstant.DELIVERY_NOTE_EDIT, params: { id } });
};
const tableRowSelectionAction = (selectedRowKeys) => {
    const select = [
        SelectAction.ALL,
        SelectAction.INVERT,
        SelectAction.NONE,
        {
            key: 'delete',
            text: 'Xóa phiếu giao hàng',
            onSelect: changableRowKeys => {
                console.log('Xóa phiếu giao hàng', tableRowSelected.value)
            },
        },
        {
            key: 'odd',
            text: 'Select Odd Row',
            onSelect: changableRowKeys => {
                let newSelectedRowKeys = [];
                newSelectedRowKeys = changableRowKeys.filter((_key, index) => index % 2 === 0);
                selectedRowKeys.value = newSelectedRowKeys;
                console.log('Select Odd Row', tableRowSelected.value)
            },
        },
        {
            key: 'even',
            text: 'Select Even Row',
            onSelect: changableRowKeys => {
                let newSelectedRowKeys = [];
                newSelectedRowKeys = changableRowKeys.filter((_key, index) => index % 2 !== 0);
                selectedRowKeys.value = newSelectedRowKeys;
            },
        }
    ];

    return select;
};
</script>
