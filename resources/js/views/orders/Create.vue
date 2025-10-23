<template>
    <div class="page-title">
        <h2><b>{{ pageTitle }}</b></h2>
    </div>

    <div class="page-content mt-3">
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
import {ref, defineProps, watch, onMounted, onBeforeUnmount} from "vue";
import {
    capitalizeFirstLetter, cloneObject,
    createArrayFromObject,
    isEmptyObject, isset,
    translate,
    useBus
} from "@/helpers/commonHelper.js";
import ButtonSave from "@/components/buttons/ButtonSave.vue";
import ButtonCancel from "@/components/buttons/ButtonCancel.vue";
import AppFormItem from "@/components/views/app-form/AppFormItem.vue";
import router from "@/router/index.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import OrderStatusConstant from "@/constants/orderStatusConstant.js";
import CommonConstant from "@/constants/commonConstant.js";
import {getCurrentRouteParams} from "@/helpers/routeHelper.js";
import OrderService from "@/services/order/orderService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {authStore} from "@/stores/authStore.js";
import {bus} from "@/libs/bus.js";

const props = defineProps({
    pageTitle: {
        type: String,
        default: translate('order.title_create')
    },
    order: {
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
const orderService = new OrderService();
const currentUser = authStore().getUser;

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
        required: true,
        params: { status: CommonConstant.STATUS_ACTIVE }
    },
    {
        type: 'entity-select',
        key: 'district_id',
        name: translate('order.district'),
        entity: EntitySelectConstant.DISTRICT,
        optionDisabledField: 'status',
        valueType: 'number',
        required: true,
        params: { status: CommonConstant.STATUS_ACTIVE }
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
        name: translate('order.telesale')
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
    }
];
const packageInformationFields = [
    {
        type: 'entity-select',
        key: 'package_id',
        entity: EntitySelectConstant.PRODUCT,
        name: translate('order.package'),
        classAdvancedFormItem: 'col-sm-12',
        valueType: 'number',
        required: true,
        params: { is_active: CommonConstant.STATUS_ACTIVE }
    },
    {
        type: 'entity-select',
        key: 'item_id',
        name: translate('order.gift'),
        entity: EntitySelectConstant.POSM,
        valueType: 'number',
        params: { status: CommonConstant.STATUS_ACTIVE }
    },
    {
        type: 'entity-select',
        key: 'item_id_2',
        name: translate('order.gift_2'),
        entity: EntitySelectConstant.POSM,
        valueType: 'number',
        params: { status: CommonConstant.STATUS_ACTIVE }
    },
    {
        type: 'entity-select',
        key: 'item_id_3',
        name: translate('order.gift_3'),
        entity: EntitySelectConstant.POSM,
        valueType: 'number',
        params: { status: CommonConstant.STATUS_ACTIVE }
    },
];
const orderInformationFields = [
    {
        type: 'date',
        key: 'order_date',
        name: translate('order.order_date'),
        required: true,
        default_value: new Date().toISOString()
    },
    {
        type: 'entity-select',
        key: 'user_id',
        name: translate('order.create_by'),
        entity: EntitySelectConstant.USER_SALE,
        maxTagCount: 1,
        valueType: 'number',
        required: true,
        default_value: currentUser.id,
        params: { status: CommonConstant.STATUS_ACTIVE },
        fieldName: {label: 'username', value: 'id'}
    },
    {
        type: 'text',
        key: 'ship_code',
        name: translate('order.ship_code'),
        required: true,
        default_value: '',
        disabled: true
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
        type: 'entity-select',
        key: 'campaign_id',
        entity: EntitySelectConstant.CAMPAIGN,
        name: translate('order.campaign'),
        valueType: 'string',
        required: true,
        params: { is_active: CommonConstant.STATUS_ACTIVE }
    },
    {
        type: 'price',
        key: 'total_payment',
        name: translate('order.total_payment_amount'),
        default_value: 0 ,
        disabled: true,
    },
];
const deliveryMethodFields = [
    {
        type: 'select',
        key: 'fot_id',
        name: translate('order.shipping_method'),
        options: createArrayFromObject(OrderStatusConstant.ORDER_STATUS.ORDER_FOT_BASIC),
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
const formData = ref(cloneObject(props.order));
const fields = [
    ...customerInformationFields,
    ...noteFields,
    ...packageInformationFields,
    ...orderInformationFields,
    ...deliveryMethodFields
];

const handleGenerateShipCode = async (userId) => {
    const response = await orderService.generateShipCode(userId);
     formData.value.ship_code= response ?? '';
}
const handleSetTotalPayment = (data) => {
    formData.value.total_payment= data.price ?? 0;
};

const prepareFormData = () => {
    fields.forEach(field => {
        //Set default value for field if empty sourceData
        if (isEmptyObject(props.order) && isset(field.default_value)) {
            formData.value[field.key] = field.default_value;
        }
        if (field.type === 'switch') {
            formData.value[field.key] = Boolean(formData.value[field.key]);
        }

    });
}

const prepareSubmitData = (fieldData) => {
    return fieldData.reduce((result, field) => {
            if (typeof field.key === 'object') {
                Object.keys(field.key).forEach((key) => {
                    result[field.key[key]] = formData.value[field.key[key]];
                });
            } else if (formData.value.hasOwnProperty(field.key)) {
                result[field.key] = formData.value[field.key];
            }
        return result;
    }, {});
};

const submit = async () => {
    const dataOrder = prepareSubmitData(fields);
    try {
        const response = await orderService.create(dataOrder);

        if (!isSuccessRequest(response)) {
            messageError(translate('order.messages.create_error'));
            localErrors.value = response.data ?? {};
            return;
        }

        messageSuccess(translate('order.messages.create_success'));
        router.push({
            name: RouteNameConstant.ORDER_EDIT,
            params: { id: response.data.id ?? 0 },
        });
    } catch (error) {
        messageError(translate('order.messages.create_error'));
        console.error(error);
    }
};

const cancel = () => {
    router.push({name: RouteNameConstant.ORDER_VIEW});
}

if (currentUser.id) {
    handleGenerateShipCode(currentUser.id);
}
prepareFormData();

useBus("package-change", handleSetTotalPayment);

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

watch(() => formData.value.user_id, () => {
    handleGenerateShipCode(formData.value.user_id)
}, {deep: true});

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

