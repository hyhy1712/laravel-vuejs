<template>
    <div class="page-title">
        <h2><b>{{ pageTitle }}</b></h2>
    </div>

    <div class="page-content mt-3" v-if="isLoadingComplete()">
        <div class="page-content mt-3">
            <a-form>
                <div class="form-two-columns" style="display: flex; gap: 16px;">
                    <div class="form-item-left" style="flex: 1;">
                        <a-card class="p-2 mb-2 mt-2">
                            <app-form-item
                                :fields="customerInformationFields"
                                :local-errors="localErrors"
                                :form-data="formData"
                                :formSectionTitle="translate('order.customer_information')"
                                classWrapperFormItem="col-12 col-sm-12 d-flex flex-wrap"
                                classFormItem="col-12 col-sm-6 p-2"
                            />
                        </a-card>

                        <a-card class="p-2 mb-2 mt-2">
                            <app-form-item
                                :fields="noteFields"
                                :local-errors="localErrors"
                                :form-data="formData"
                                :formSectionTitle="translate('order.note')"
                                classFormItem="p-2"
                            />
                        </a-card>

                        <a-card class="p-2 mb-2 mt-2">
                            <app-form-item
                                :fields="packageInformationFields"
                                :local-errors="localErrors"
                                :form-data="formData"
                                :formSectionTitle="translate('order.package_information')"
                                classWrapperFormItem="col-12 col-sm-12 d-flex flex-wrap"
                                classFormItem="col-12 col-sm-6 p-2"
                            />
                        </a-card>
                    </div>

                    <div class="form-item-right" style="flex: 0 0 30%;">
                        <a-card class="p-2 mb-2 mt-2">
                            <app-form-item
                                :fields="orderInformationFields"
                                :local-errors="localErrors"
                                :form-data="formData"
                                :formSectionTitle="translate('order.single_information')"
                            />
                        </a-card>

                        <a-card class="p-2 mb-2 mt-2">
                            <app-form-item
                                :fields="deliveryMethodFields"
                                :local-errors="localErrors"
                                :form-data="formData"
                                :formSectionTitle="translate('order.delivery_form')"
                            />
                        </a-card>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button-save @click="submit"></button-save>
                    <button-cancel @click="cancel"></button-cancel>
                </div>
            </a-form>
        </div>
    </div>

</template>

<script setup>
import {ref, defineProps, watch} from "vue";
import {
    capitalizeFirstLetter,
    cloneObject,
    createArrayFromObject,
    isEmptyObject,
    translate
} from "@/helpers/commonHelper.js";
import ButtonSave from "@/components/buttons/ButtonSave.vue";
import ButtonCancel from "@/components/buttons/ButtonCancel.vue";
import AppFormItem from "@/components/views/app-form/AppFormItem.vue";
import router from "@/router/index.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import OrderStatusConstant from "@/constants/orderStatusConstant.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import {useLoading} from "@/composables/loading.js";
import {getCurrentRouteParams} from "@/helpers/routeHelper.js";
import OrderService from "@/services/order/orderService.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";

const props = defineProps({
    pageTitle: {
        type: String,
        default: translate('order.title_edit')
    },
    role: {
        type: Object,
        default: {}
    },
    errors: {
        type: Object,
        default: {}
    },
    updateRole: {
        type: Function,
        default: null
    }
});
const localErrors = ref({});
const formData = ref({});
const order = ref({});
const orderId = getCurrentRouteParams('id');
const hasPermissionEditUserCare = hasPermissions(PermissionConstant.ORDER_EDIT_RESPONSIBLE_PERSON);
const orderService = new OrderService();
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();

const customerInformationFields = [
    {
        type: 'text',
        key: 'customer_name',
        name: translate('order.customer_name'),
        required: true
    },
    {
        type: 'phone',
        key: 'phone',
        name: translate('order.phone'),
        disabled: true,
        required: true
    },
    {
        type: 'text',
        key: 'child_name',
        name: translate('order.child_name'),
        disabled: true,
        required: true
    },
    {
        type: 'phone',
        key: 'receiver_phone',
        name: translate('order.receiver_phone'),
        required: true
    },
    {
        type: 'entity-select',
        key: 'province_id',
        name: translate('order.province'),
        entity: EntitySelectConstant.PROVINCE,
        optionDisabledField: 'status',
        valueType: 'number',
        required: true
    },
    {
        type: 'entity-select',
        key: 'district_id',
        name: translate('order.district'),
        entity: EntitySelectConstant.DISTRICT,
        optionDisabledField: 'status',
        valueType: 'number',
        required: true
    },
    {
        type: 'text',
        key: 'address',
        name: translate('order.address'),
        required: true,
        classAdvancedFormItem: 'col-sm-12',
    }
];
const noteFields = [
    {
        type: 'text-area',
        key: 'note_tele',
        name: translate('order.telesale'),
        required: true,
        disabled: true
    },
    {
        type: 'text-area',
        key: 'note',
        name: translate('order.bill_of_lading')
    },
    {
        type: 'text-area',
        key: 'note_cp',
        name: translate('order.delivery_note')
    },
    {
        type: 'text-area',
        key: 'note_accounting',
        name: translate('order.accounting_note'),
        disabled: true
    }
];
const packageInformationFields = [
    {
        type: 'text',
        key: 'package_name',
        name: translate('order.package'),
        disabled: true,
        classAdvancedFormItem: 'col-sm-12',
    },
    {
        type: 'text',
        key: 'main_order_name',
        name: translate('order.main_package'),
        disabled: true,
        classAdvancedFormItem: 'col-sm-12',
    },
    {
        type: 'entity-select',
        key: 'item_id',
        name: translate('order.gift'),
        entity: EntitySelectConstant.POSM,
        valueType: 'number'
    },
    {
        type: 'entity-select',
        key: 'item_id_2',
        name: translate('order.gift_2'),
        entity: EntitySelectConstant.POSM,
        valueType: 'number'
    }, {
        type: 'entity-select',
        key: 'item_id_3',
        name: translate('order.gift_3'),
        entity: EntitySelectConstant.POSM,
        valueType: 'number'
    },
];
const orderInformationFields = [
    {
        type: 'date',
        key: 'order_date',
        name: translate('order.order_date'),
        required: true
    },
    {
        type: 'select',
        key: 'status',
        name: translate('order.order_status'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.STATUS),
        valueType: 'number',
        required: true
    },
    {
        type: 'text',
        key: 'ship_code',
        name: translate('order.ship_code'),
        disabled: true,
        required: true
    },
    {
        type: 'text',
        key: 'reference_code',
        name: translate('order.reference_code')
    },
    {
        type: 'entity-select',
        key: 'user_id',
        name: translate('order.create_by'),
        entity: EntitySelectConstant.USER_SALE,
        maxTagCount: 1,
        valueType: 'number',
        required: true
    },
    {
        type: 'entity-select',
        key: 'user_care_id',
        name: translate('order.assigned'),
        entity: EntitySelectConstant.USER_SALE,
        disabled: !hasPermissionEditUserCare,
        valueType: 'number',
        required: true
    },
    {
        type: 'select',
        key: 'payment_method',
        name: translate('order.payment_method'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD),
        valueType: 'number',
        required: true
    },
    {
        type: 'price',
        key: 'price',
        name: translate('order.price'),
        disabled: true,
        required: true
    },
    {
        type: 'price',
        key: 'price_discount',
        name: translate('order.price_discount'),
        required: true
    },
    {
        type: 'price',
        key: 'total_payment',
        name: translate('order.total_payment_amount'),
        required: true,
        disabled: true
    },
    {
        type: 'select',
        key: 'payment_status',
        name: translate('order.payment_status'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.PAYMENT_STATUS),
        valueType: 'number',
        required: true,
        disabled: true
    },
    {
        type: 'price',
        key: 'money_received',
        name: translate('order.money_received'),
        required: true,
        disabled: true
    },
];
const deliveryMethodFields = [
    {
        type: 'select',
        key: 'fot_id',
        name: translate('order.shipping_method'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_FOT),
        valueType: 'number',
        required: true
    },
    {
        type: 'select',
        key: 'delivery_unit',
        name: translate('order.shipping_unit'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER),
        valueType: 'number'
    }
];
const fields = [
    ...customerInformationFields,
    ...noteFields,
    ...packageInformationFields,
    ...orderInformationFields,
    ...deliveryMethodFields
];

const getDetailOrder = () => {
    setLoading();
    orderService.detail(orderId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        formData.value = data;
        setLoadingComplete();
    })
}

const prepareSubmitData = (fields) => {
    return fields.reduce((result, field) => {
        if (!field.disabled) {
            if (typeof field.key === 'object') {
                Object.keys(field.key).forEach((key) => {
                    result[field.key[key]] = formData.value[field.key[key]];
                });
            } else if (formData.value.hasOwnProperty(field.key)) {
                result[field.key] = formData.value[field.key];
            }
        }
        return result;
    }, {});
};

const submit = () => {
    const dataOrder = prepareSubmitData(fields, formData);

    orderService.update(orderId, dataOrder).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('order.messages.update_success'));
            return router.push({name: RouteNameConstant.ORDER_VIEW});
        }
        messageError(translate('order.messages.update_fail'));
        localErrors.value = data.data ?? {};
    })
}

const cancel = () => {
    router.push({name: RouteNameConstant.ORDER_VIEW});
}

getDetailOrder();

watch(
    () => localErrors.value,
    (errors) => {
        const updatedErrors = {...errors};

        Object.keys(updatedErrors).forEach((fieldKey) => {
            const field = fields.find(field => field.key === fieldKey);
            if (!field) return;

            updatedErrors[fieldKey] = updatedErrors[fieldKey].map(message => {
                let keyLabel = fieldKey.replace(/_/g, ' ');
                message = message.replace(keyLabel, 'thông tin này').toLowerCase().trim();
                return capitalizeFirstLetter(message);
            });
        });

        if (JSON.stringify(updatedErrors) !== JSON.stringify(localErrors.value)) {
            localErrors.value = updatedErrors;
        }
    },
    {immediate: true, deep: true}
);

</script>

<style>
.form-two-columns {
    display: flex;
    gap: 24px;
}
.form-wrapper {
    display: flex;
    gap: 16px;
}

.form-item-left {
    flex: 0 0 70%;
}
 .ant-form-item {
     margin-bottom: 16px;
}
.form-item-left .ant-form-item {
    padding-bottom: 0 !important;
    padding-top: 0 !important;
}
.form-item-right {
    flex: 0 0 30%;
}
.ant-card {
    margin-bottom: 16px !important;
}

@media (max-width: 768px) {
    .form-two-columns {
        flex-direction: column;
    }

    .form-item-left,
    .form-item-right {
        flex: 0 0 100%;
    }
}
</style>

