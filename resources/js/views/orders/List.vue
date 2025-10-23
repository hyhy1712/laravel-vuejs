<template>
    <app-page
        ref="childRef"
        :page-title="$t('order.title')"
        :advanced-search-input="advancedSearchInput"
        :columns="columns"
        :table-scroll="{x:1000}"
        :fetch-data="fetchData"
        :action-carousel="actionCarousel"
        :action-add="hasPermissionCreate ? actionAdd : null"
        :action-export="hasPermissionExport ? actionExport : null"
        :action-bulk="actionBulk"
    >
    </app-page>
</template>

<script lang="jsx" setup>
import {ref} from "vue";
import moment from 'moment'
import AppPage from "@/components/views/AppPage.vue";
import OrderService from "@/services/order/orderService.js";
import {convertConstantObjectToDataSelect, translate, createArrayFromObject, formatCurrency} from "@/helpers/commonHelper.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import OrderStatusConstant from "@/constants/orderStatusConstant.js";
import router from "@/router/index.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import GroupsConstant from "@/constants/groupsConstant.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";

const actionCarousel = ref({});
const childRef = ref();
const orderService = new OrderService();
const statusOld = ref(undefined);

const hasPermissionCreate = hasPermissions(PermissionConstant.ORDER_CREATE);
const hasPermissionExport = hasPermissions(PermissionConstant.ORDER_EXPORT);
const hasPermissionEdit = hasPermissions(PermissionConstant.ORDER_EDIT);
const hasPermissionShowPdf = hasPermissions(PermissionConstant.ORDER_SHOW_PDF);

const fetchData = async (params) => {
    const result = await orderService.getList(params);
    prepareStatusCarouselData(result, params);
    return result?.orders;
};

const prepareStatusCarouselData = (result = {}, params) => {
    const selectedStatuses = params?.status ?? [];
    const isSingleStatusSelected = Array.isArray(selectedStatuses) && selectedStatuses.length === 1;

    const data = Object.entries(OrderStatusConstant.ORDER_STATUS.STATUS_NEW).map(
        ([key, item]) => {
            const numericStatus = Number(item?.id);
            return {
                name:  item?.label,
                total: Number(result.orderStatusTotals?.[item?.id] ?? 0),
                value: numericStatus,
                active: isSingleStatusSelected && selectedStatuses[0] === numericStatus,
            };
        }
    );
    actionCarousel.value = {
        data,
        onAction: (status) => {
            const isSame = statusOld.value === status;
            statusOld.value = isSame ? undefined : status;

            childRef.value?.appendSearchData({ status: isSame ? [] : [status] });
            childRef.value?.fetchData();
        }
    };
};


const columns = [
    {
        title: translate('order.single_information'),
        width: '18%',
        customRender: ({ text, record }) => {
            const superShipLink = 'https://khachhang.supership.vn/orders/detail?code=';
            const bestExpressLink = 'https://www.best-inc.vn/my#/orderDetail/';
            return (
                <div>
                    {record.ship_code && (
                        <span style={{ display: 'block' }} title={record.ship_code}>
                            {hasPermissionEdit ? (
                                <RouterLink to={{ name: RouteNameConstant.ORDER_EDIT, params: { id: record.id } }}>
                                    {record.ship_code}
                                </RouterLink>
                            ) : (
                                <b>{record.ship_code}</b>
                            )}
                        </span>
                    )}

                    {hasPermissionShowPdf && (
                        <span style={{ display: 'block' }} title="Show PDF">
                        <b>{translate('order.serial_number')}: </b>
                        <a
                            href={router.resolve({
                                name: RouteNameConstant.ORDER_SHOW_PDF,
                                params: { id: record.id }
                            }).href}
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                          Show PDF
                        </a>
                      </span>
                    )}

                    {record.created_at && (
                        <span style={{ display: 'block' }} title={record.created_at}>
                            <b>{translate('order.created_at')}: </b>
                            {moment(record.created_at).format('DD/MM/YYYY H:mm:ss')}
                        </span>
                    )}

                    {record.order_date && (
                        <span style={{ display: 'block' }} title={record.order_date}>
                            <b>{translate('order.order_date')}: </b>
                            {moment(record.order_date).format('DD/MM/YYYY')}
                        </span>
                    )}

                    {record.reference_code && (() => {
                        let content;
                        if (record.delivery_unit === OrderStatusConstant.SHIPPING_CARRIER_SUPER_SHIP_ID) {
                            content = (
                                <a href={`${superShipLink}${record.reference_code}`} target="_blank" rel="noopener">
                                    {record.reference_code}
                                </a>
                            );
                        } else if (record.delivery_unit === OrderStatusConstant.SHIPPING_CARRIER_BEST_EXPRESS_ID) {
                            content = (
                                <a href={`${bestExpressLink}${record.reference_code}`} target="_blank" rel="noopener">
                                    {record.reference_code}
                                </a>
                            );
                        } else {
                            content = record.reference_code;
                        }

                        return (
                            <span style={{ display: 'block' }} title={record.reference_code}>
                                <b>{translate('order.reference_code')}:</b> {content}
                            </span>
                        );
                    })()}

                    {record.fot_id != null &&
                        OrderStatusConstant.ORDER_STATUS.ORDER_FOT[record.fot_id] && (
                            <span style={{display: 'block'}} title={record.fot_id}>
                                <b>{translate('order.shipping_method')}: </b>
                                {OrderStatusConstant.ORDER_STATUS.ORDER_FOT[record.fot_id]}
                            </span>
                        )}

                    {record.delivery_unit != null &&
                        OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER[record.delivery_unit] && (
                            <span style={{display: 'block'}} title={record.delivery_unit}>
                                <b>{translate('order.shipping_unit')}: </b>
                                {OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER[record.delivery_unit]}
                            </span>
                        )}

                    {record.payment_method != null &&
                        OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD[record.payment_method] && (
                            <span style={{display: 'block'}} title={record.delivery_unit}>
                                <b>{translate('order.payment_method')}: </b>
                                {OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD[record.payment_method]}
                            </span>
                        )}
                </div>
            );
        }
    },
    {
        title: translate('order.customer_information'),
        width: '18%',
        customRender: ({text, record}) => {
            return (
                <div>
                    {record.customer_name && (
                        <span style={{display: 'block'}} title={record.customer_name}>
                            <b>{translate('order.customer_name')}: </b>
                            {record.customer_name}
                        </span>
                    )}
                    {record.phone && (
                        <span style={{display: 'block'}} title={record.phone}>
                            <b>{translate('order.phone')}: </b>
                            <a href={`tel:${record.phone}`}>{record.phone}</a>
                        </span>
                    )}
                    {record.receiver_phone && (
                        <span style={{display: 'block'}} title={record.receiver_phone}>
                            <b>{translate('order.receiver_phone')}: </b>
                            <a href={`tel:${record.receiver_phone}`}>{record.receiver_phone}</a>
                        </span>
                    )}
                    {record.province_info != null && (
                        <span style={{display: 'block'}} title={record.province_info.name}>
                            <b>{translate('order.province')}: </b>
                            {record.province_info.name}
                        </span>
                    )}
                    {record.district_info != null && (
                        <span style={{display: 'block'}} title={record.district_info.name}>
                            <b>{translate('order.district')}: </b>
                            {record.district_info.name}
                        </span>
                    )}
                    {record.address != null && (
                        <span style={{display: 'block'}} title={record.address}>
                            <b>{translate('order.address')}: </b>
                            {record.address}
                        </span>
                    )}
                </div>
            );
        }
    },
    {
        title: translate('order.package_information'),
        width: '20%',
        customRender: ({text, record}) => {
            return (
                <div>
                    {record.package != null && (
                        <span style={{display: 'block'}} title={record.package.name}>
                            <b>{translate('order.package')}: </b>
                            {record.package.name}
                        </span>
                    )}
                    {record.price != null && (
                        <span style={{display: 'block'}} title={record.price}>
                            <b>{translate('order.price')}: </b>{formatCurrency(record.price ?? 0)}
                        </span>
                    )}
                    {record.gift != null && (
                        <span style={{display: 'block'}} title={record.gift.name}>
                            <b>{translate('order.gift')}: </b>
                            {record.gift.name}
                        </span>
                    )}
                    {record.gift_2 != null && (
                        <span style={{display: 'block'}} title={record.gift_2.name}>
                            <b>{translate('order.gift_2')}: </b>
                            {record.gift_2.name}
                        </span>
                    )}
                    {record.gift_3 != null && (
                        <span style={{display: 'block'}} title={record.gift_3.name}>
                            <b>{translate('order.gift_3')}: </b>
                            {record.gift_3.name}
                        </span>
                    )}
                </div>
            );
        }
    },
    {
        title: translate('order.processing_status'),
        width: '12%',
        customRender: ({text, record}) => {
            return (
                <div>
                    {record.status != null &&
                        OrderStatusConstant.ORDER_STATUS.STATUS[record.status] && (
                            <span style={{display: 'block'}} title={record.status}>
                                <b>{translate('order.status')}: </b>
                                {OrderStatusConstant.ORDER_STATUS.STATUS[record.status]}
                            </span>
                        )}
                    {record.user_info != null && (
                        <span style={{display: 'block'}} title={record.user_info.username}>
                            <b>{translate('order.create_by')}: </b>
                            {record.user_info.username}
                        </span>
                    )}
                    {record.user_care != null && (
                        <span style={{display: 'block'}} title={record.user_care.username}>
                            <b>{translate('order.assigned')}: </b>
                            {record.user_care.username}
                        </span>
                    )}
                </div>
            );
        }
    },
    {
        title: translate('order.note'),
        width: "30%",
        customRender: ({text, record}) => {
            return (
                <div>
                    {record.note && (
                        <span style={{display: 'block'}} title={record.note}>
                            <b>{translate('order.bill_of_lading')}: </b>
                            {record.note}
                        </span>
                    )}
                    {record.note_tele && (
                        <span style={{display: 'block'}} title={record.note_tele}>
                            <b>{translate('order.telesale')}: </b>
                            {record.note_tele}
                        </span>
                    )}
                    {record.note_cp && (
                        <span style={{display: 'block'}} title={record.note_cp}>
                            <b>{translate('order.delivery_note')}: </b>
                            {record.note_cp}
                        </span>
                    )}
                </div>
            );
        }
    }
];

const advancedSearchInput = [
    {
        type: 'range-picker',
        key: 'created_at_range',
        name: translate('order.created_at')
    },
    {
        type: 'range-picker',
        key: 'order_date_range',
        name: translate('order.order_date')
    },
    {
        type: 'phone',
        key: 'phone',
        name: translate('order.phone')
    },
    {
        type: 'select',
        key: 'status',
        name: translate('order.order_status'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.STATUS),
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'user_id',
        name: translate('order.create_by'),
        entity: EntitySelectConstant.SEARCH_USER,
        size: 'middle',
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'user_care_id',
        name: translate('order.assigned'),
        entity: EntitySelectConstant.SEARCH_USER,
        size: 'middle',
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'business_unit_type',
        name: translate('order.bu'),
        options: convertConstantObjectToDataSelect(GroupsConstant.BUSINESS_UNIT_TYPE, "String"),
        multiple: true,
        valueType: "number"
    },
    {
        type: 'entity-select',
        key: 'group_id',
        name: translate('order.group'),
        entity: EntitySelectConstant.GROUP,
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'province_id',
        entity: EntitySelectConstant.PROVINCE,
        name: translate('order.province'),
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'district_id',
        entity: EntitySelectConstant.DISTRICT,
        name: translate('order.district'),
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'fot_id',
        name: translate('order.shipping_method'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_FOT),
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'delivery_unit',
        name: translate('order.shipping_unit'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER),
        multiple: true,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'payment_method',
        name: translate('order.payment_method'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD),
        multiple:true,
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'category_id',
        entity: EntitySelectConstant.CATEGORY,
        name: translate('order.category'),
        multiple: false,
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'campaign_name',
        entity: EntitySelectConstant.CAMPAIGN,
        name: translate('order.campaign'),
        multiple: true,
        valueType: 'string',
        fieldName: {label: 'name', value: 'name'}
    },
    {
        type: 'entity-select',
        key: 'source_type',
        entity: EntitySelectConstant.CAMPAIGN_ATTRIBUTE,
        name: translate('campaigns.columns.source_type'),
        multiple: false,
        valueType: 'number',
        fieldName: {label: 'value', value: 'id'}
    },
    {
        type: 'select',
        key: 'money_received',
        name: translate('order.money_received_status.label'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_MONEY_RECEIVED_STATUS),
        multiple:false,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'return_status',
        name: translate('order.return_status.label'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_RETURN_STATUS),
        multiple:false,
        valueType: 'number'
    },
];

const actionAdd = () => {
    router.push({name: RouteNameConstant.ORDER_CREATE});
}

const actionExport = (params) => {
    return orderService.export(params);
}

const actionBulk = [
    {
        "label": translate('order.actions.shipping_unit.title'),
        "description": '',
        "messages": {
            "success": translate('order.actions.shipping_unit.messages.success'),
            "error": translate('order.actions.shipping_unit.messages.error'),
        },
        "permission": hasPermissions(PermissionConstant.ORDER_UPDATE_SHIPPING_UNIT),
        "fields": [
            {
                type: 'select',
                key: 'delivery_unit',
                name: translate('order.shipping_unit'),
                options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER),
                valueType: 'number',
                required: true
            }
        ],
        "onAction": (data) => {
            return orderService.updateShippingUnit(data);
        },
        "onSuccess": (response) => {
            return isSuccessRequest(response);
        }
    },
    {
        "label": translate('order.actions.close.title'),
        "description": translate('order.actions.close.description'),
        "messages": {
            "success": translate('order.actions.close.messages.success'),
            "error": translate('order.actions.close.messages.error'),
        },
        "permission": hasPermissions(PermissionConstant.ORDER_CLOSE),
        "onAction": ({ids}) => {
            return orderService.close({ids});
        },
        "onSuccess": (response) => {
            return true;
        }
    },
    {
        "label": translate('order.actions.showMultiplePdf.title'),
        "description": translate('order.actions.showMultiplePdf.description'),
        "messages": {
            "success": translate('order.actions.showMultiplePdf.messages.success'),
            "error": translate('order.actions.showMultiplePdf.messages.error'),
        },
        "permission": hasPermissions(PermissionConstant.ORDER_SHOW_MULTIPLE_PDF),
        "onAction": ({ids}) => {
            const url = router.resolve({
                name: RouteNameConstant.ORDERS_SHOW_MULTIPLE_PDF,
                query: {ids}
            }).href;
            window.open(url, '_blank');
        },
        "onSuccess": (response) => {
            return true;
        }
    }
];

</script>

<style>
.ant-table-cell {
    vertical-align: top !important;
}
</style>
