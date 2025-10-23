<template>
    <model-form
        v-model:open-modal-form="openModal"
        @close="emit('close')"
        :data-model-form="data"
        :title="title"
        :content="content"
        :errors-model-form="errors"
        :fields-model-form="fields"
        :submit="submit"
        :width-model="widthModel"
        classWrapperFormItem="col-12 col-sm-12 d-flex flex-wrap"
        classFormItem="col-12 col-sm-4 p-2"

    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";
import ModelForm from "@/components/modals/ModalForm.vue";
import {translate, cloneObject, convertConstantObjectToDataSelect} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import CategoryService from "@/services/categoryService.js";
import CategoiesConstant from "@/constants/categoriesConstant.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";

const categoryService = new CategoryService();
const props = defineProps({
    title: {
        type: String,
        default: translate('categories.title_create')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    updateSubmit: {
        type: Function
    },
    data: {
        type: Object,
        default: {}
    },
    widthModel: {
        type: String,
        default: "90%"
    },
});
const emit = defineEmits(['close']);
const openModal = defineModel('openModalForm');
const errors = ref(cloneObject(props.errors));
const fields = [
    {
        type: 'text',
        key: 'name',
        name: translate('categories.columns.name'),
        required: true
    },
    {
        type: 'text',
        key: 'code',
        name: translate('categories.columns.code'),
        required: true
    },
    {
        type: 'text',
        key: 'bitrix_category_id',
        name: translate('categories.columns.bitrix_id')
    },
    {
        type: 'text',
        key: 'bitrix_category_name',
        name: translate('categories.columns.bitrix_name')
    },
    // todo Nhóm sản phẩm
    {
        type: 'entity-select',
        key: 'source_type',
        entity: EntitySelectConstant.CAMPAIGN_ATTRIBUTE,
        name: translate('campaigns.columns.source_type'),
        valueType: 'number'
    },
    {
        type: 'text',
        key: 'product_name_sms',
        name: translate('categories.columns.send_sms_product_name')
    },
    {
        type: 'text',
        key: 'accept_code_license',
        name: translate('categories.columns.code_license')
    },
    {
        type: 'text',
        key: 'type_number_license',
        name: translate('categories.columns.id_license')
    },
    {
        type: 'select',
        key: 'product',
        name: translate('categories.columns.product'),// Dropdow
        options: convertConstantObjectToDataSelect(CategoiesConstant.PRODUCT_GROUP, "String"),
        required: true
    },
    {
        type: 'select',
        key: 'type',
        name: translate('categories.columns.type'),// Dropdow
        options: convertConstantObjectToDataSelect(CategoiesConstant.TYPE_OPTIONS, "String"),
        valueType: "string",
        default_value: CategoiesConstant.TYPE_CATEGORY,
        required: true
    },
    {
        type: 'select',
        key: 'is_show_pdf',
        name: translate('categories.columns.display_code_pdf'),// Dropdow
        options: convertConstantObjectToDataSelect(CategoiesConstant.DISPLAY_CODE_PDF_OPTIONS, ),
        default_value: CategoiesConstant.DISPLAY_CODE_PDF.SHOW,
        required: true
    },
    {
        type: 'switch',
        key: 'status',
        name: translate('categories.columns.status'),
        default_value: true
    }
];
const submit = (formData) => {
    if (props.updateSubmit) {
        props.updateSubmit(formData);
        return;
    }

    categoryService.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('categories.messages.create_success'));
            openModal.value = false;
            emit('close');
            return;
        }
        messageError(translate('categories.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}
</script>
