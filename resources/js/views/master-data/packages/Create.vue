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
import {translate, cloneObject, convertConstantObjectToDataSelect} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import PackageServices from "@/services/product/packageServices.js";
import CampaignsConstant from "@/constants/campaignsConstant.js";
import CommonConstant from "@/constants/commonConstant.js";

const packageServices = new PackageServices();
const props = defineProps({
    title: {
        type: String,
        default: translate('packages.title_create')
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
});
const emit = defineEmits(['close']);
const openModal = defineModel('openModalForm');
const errors = ref(cloneObject(props.errors));
const fields = [
    {
        type: 'text',
        key: 'name',
        name: translate('packages.columns.name'),
        required: true
    },
    {
        type: 'entity-select',
        key: 'type',
        entity: EntitySelectConstant.CATEGORY,
        name: translate('packages.columns.type'),
        valueType: 'number',
        required: true
    },
    {
        type: 'number',
        key: 'price',
        name: translate('packages.columns.price'),
        required: true
    },
    {
        type: 'number',
        key: 'day',
        name: translate('packages.columns.day'),
        required: true
    },
    {
        type: 'datetime-local',
        key: 'start_time',
        name: translate('packages.columns.start_time')
    },
    {
        type: 'datetime-local',
        key: 'end_time',
        name: translate('packages.columns.end_time')
    },
    {
        type: 'switch',
        key: 'is_active',
        name: translate('categories.columns.status'),
        default_value: true
    }
];
const submit = (formData) => {
    if (props.updateSubmit) {
        props.updateSubmit(formData);
        return;
    }

    packageServices.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('packages.messages.create_success'));
            openModal.value = false;
            emit('close');
            return;
        }
        messageError(translate('packages.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}
</script>
