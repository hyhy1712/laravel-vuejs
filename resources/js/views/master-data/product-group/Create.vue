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

    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";
import ModelForm from "@/components/modals/ModalForm.vue";
import {translate, cloneObject} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import ProductGroupService from "@/services/product/productGroupService.js";

const productGroupService = new ProductGroupService();
const props = defineProps({
    title: {
        type: String,
        default: translate('product-group.title_create')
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
        default: "70%"
    },
});
const emit = defineEmits(['close']);
const openModal = defineModel('openModalForm');
const errors = ref(cloneObject(props.errors));
const fields = [
    {
        type: 'text',
        key: 'name',
        name: translate('product-group.columns.name'),
        required: true
    },
    {
        type: 'text',
        key: 'code',
        name: translate('product-group.columns.code'),
        required: true
    },
    {
        type: 'text',
        key: 'bitrix_id',
        name: translate('product-group.columns.bitrix_id')
    },
    {
        type: 'switch',
        key: 'status',
        name: translate('product-group.columns.status'),
        default_value: true
    }
];
const submit = (formData) => {
    if (props.updateSubmit) {
        props.updateSubmit(formData);
        return;
    }

    productGroupService.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('product-group.messages.create_success'));
            openModal.value = false;
            emit('close');
            return;
        }
        messageError(translate('product-group.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}
</script>
