<template>
    <div class="card-container">
        <div class="page-title">
            <h2><b>{{ pageTitle }}</b></h2>
        </div>
        <div class="page-content mt-3">
            <div v-if="isLoadingComplete()" class="page-content mt-3">
                <a-card class="p-2">
                    <app-form
                        :fields="fields"
                        :errors="errors"
                        :source-data="deliveryNote"
                        :submit="submit"
                        :cancel="cancel"
                        classWrapperFormItem="col-12 col-sm-12 d-flex flex-wrap"
                        classFormItem="col-12 col-sm-4 p-2"
                    >
                        <template v-slot:more-field>
                            <app-page
                                :page-title="$t('delivery_note.columns.product_list')"
                                :columns="columns"
                                :fetch-data="getProductList"
                                :use-row-selection="false"
                                :can-search="false"
                                :can-action="false"
                            />
                        </template>
                    </app-form>
                </a-card>

            </div>
        </div>
    </div>
</template>

<script lang="jsx" setup>
import {ref, defineProps} from "vue";
import router from "@/router/index.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageSuccess, messageError} from "@/helpers/messageHelper.js";
import {
    isEmptyObject,
    translate,
    convertConstantObjectToDataSelect,
    formatToVietnameseCurrency
} from "@/helpers/commonHelper.js";
import {getCurrentRouteParams} from "@/helpers/routeHelper.js";
import {cloneObject} from "@/helpers/commonHelper.js";
import AppForm from "@/components/views/AppForm.vue";
import DeliveryNoteService from "@/services/order/deliveryNoteService.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import {useLoading} from "@/composables/loading.js";
import DeliveryNoteRequest from "@/requests/order/deliveryNoteRequest.js";
import OrderStatusConstant from "@/constants/orderStatusConstant.js";
import AppPage from "@/components/views/AppPage.vue";

const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const props = defineProps({
    pageTitle: {
        type: String,
        default: translate('delivery_note.title_edit')
    },
    errors: {
        type: [String, Number, Array, Object],
        default: {}
    },
    disabledField: {
        type: Array,
        default: []
    }
});

const deliveryNote = ref({});
const deliveryNoteId = getCurrentRouteParams('id');
const errors = ref(cloneObject(props.errors));

const fields = [
    {
        type: 'text',
        key: 'name',
        name: translate('delivery_note.columns.name'),
        required: true
    },
    {
        type: 'phone',
        key: 'phone',
        name: translate('delivery_note.columns.phone'),
        required: true
    },
    {
        type: 'date',
        key: 'order_date',
        name: translate('delivery_note.columns.order_date'),
        required: true,
        disabled: true
    },
    {
        type: 'select-province-district',
        entity: EntitySelectConstant.PROVINCE_DISTRICT,
        key: {
            "province_id": "province_id",
            "district_id": "district_id"
        },
        classAdvancedFormItem: 'col-sm-8',
        required: true,
        hiddenTitleAndError: true,
        groupField: true
    },
    {
        type: 'text',
        key: 'address',
        name: translate('delivery_note.columns.address'),
        required: true
    },
    {
        type: 'text',
        key: 'delivery_order_code',
        name: translate('delivery_note.columns.delivery_order_code'),
        disabled: true
    },
    {
        type: 'text',
        key: 'reference_code',
        name: translate('delivery_note.columns.reference_code'),
        disabled: true
    },
    {
        type: 'text',
        key: 'user_care_id',
        name: translate('delivery_note.columns.user_care'),
        disabled: true
    },
    {
        type: 'select',
        key: 'status',
        name: translate('delivery_note.columns.status'),
        options: convertConstantObjectToDataSelect(OrderStatusConstant.ORDER_STATUS.STATUS),
        required: true
    },
    {
        type: 'select',
        key: 'payment_method',
        name: translate('delivery_note.columns.payment_method'),
        options: convertConstantObjectToDataSelect(OrderStatusConstant.ORDER_STATUS.ORDER_PAYMENT_METHOD),
        required: true
    },
    {
        type: 'select',
        key: 'shipping_carrier',
        name: translate('delivery_note.columns.shipping_carrier'),
        options: convertConstantObjectToDataSelect(OrderStatusConstant.ORDER_STATUS.SHIPPING_CARRIER),
        required: true
    },
    {
        type: 'text-area',
        key: 'notes',
        name: translate('delivery_note.columns.note'),
        classAdvancedFormItem: 'col-sm-12',
    }

];
const columns = [
    {
        title: translate('delivery_note.columns.product_name'),
        width: 5,
        dataIndex: 'product_name',
        key: 'product_name',
        customRender: ({text, record}) => (
            <div>
                <p>
                    {record.package_info.name}
                </p>

            </div>
        )
    },
    {
        title: translate('delivery_note.columns.quantity'),
        width: 5,
        dataIndex: 'quantity',
        key: 'quantity',
    },
    {
        title: translate('delivery_note.columns.discount'),
        width: 5,
        dataIndex: 'discount',
        key: 'discount',
    },
    {
        title: translate('delivery_note.columns.total'),
        width: 5,
        dataIndex: 'total',
        key: 'total',
        customRender: ({ text, record }) => {
            return formatToVietnameseCurrency(record.total);
        }
    },
];

const deliveryNoteService = new DeliveryNoteService();
const deliveryNoteRequest = new DeliveryNoteRequest();

const getDetailDeliveryNote = () => {
    setLoading();
    deliveryNoteService.detail(deliveryNoteId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        customDataDeliveryNote(data);
        deliveryNote.value = data;
        setLoadingComplete();
    })
}

const customDataDeliveryNote = (data) => {
    data.product_list = '';
    data.user_care_id = data.user_care_id.username;

}

const getProductList = () => {
    return {data: deliveryNote.value.order.order_products};
}

const submit = async (formData) => {
    setLoading();
    const {isValid, errorMessages} = await deliveryNoteRequest.validate(formData);
    if (!isValid) {
        errors.value = errorMessages;
        setLoadingComplete();
        return;
    }
    deliveryNoteService.update(deliveryNoteId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('delivery_note.messages.update_success'));
            router.push({name: RouteNameConstant.DELIVERY_NOTE_VIEW});
            return;
        }
        messageError(translate('delivery_note.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    });
};

const cancel = () => {
    router.push({name: RouteNameConstant.DELIVERY_NOTE_VIEW});
}


getDetailDeliveryNote();
</script>
<style scoped>
.card-container p {
    margin: 0;
}

.card-container > .ant-tabs-card .ant-tabs-content {
    height: 120px;
    margin-top: -16px;
}

.card-container > .ant-tabs-card .ant-tabs-content > .ant-tabs-tabpane {
    padding: 16px;
    background: #fff;
}

.card-container > .ant-tabs-card > .ant-tabs-nav::before {
    display: none;
}

.card-container > .ant-tabs-card .ant-tabs-tab,
[data-theme='compact'] .card-container > .ant-tabs-card .ant-tabs-tab {
    background: transparent;
    border-color: transparent;
}

.card-container > .ant-tabs-card .ant-tabs-tab-active,
[data-theme='compact'] .card-container > .ant-tabs-card .ant-tabs-tab-active {
    background: #fff;
    border-color: #fff;
}

#components-tabs-demo-card-top .code-box-demo {
    padding: 24px;
    overflow: hidden;
    background: #f5f5f5;
}

[data-theme='compact'] .card-container > .ant-tabs-card .ant-tabs-content {
    height: 120px;
    margin-top: -8px;
}

[data-theme='dark'] .card-container > .ant-tabs-card .ant-tabs-tab {
    background: transparent;
    border-color: transparent;
}

[data-theme='dark'] #components-tabs-demo-card-top .code-box-demo {
    background: #000;
}

[data-theme='dark'] .card-container > .ant-tabs-card .ant-tabs-content > .ant-tabs-tabpane {
    background: #141414;
}

[data-theme='dark'] .card-container > .ant-tabs-card .ant-tabs-tab-active {
    background: #141414;
    border-color: #141414;
}
</style>
