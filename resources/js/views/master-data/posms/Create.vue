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
import PosmService from "@/services/product/posmService.js";


const posmService = new PosmService();
const props = defineProps({
    title: {
        type: String,
        default: translate('posm.title_create')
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
        name: translate('posm.columns.name'),
        required: true
    },
    {
        type: 'text',
        key: 'bitrix_posm_id',
        name: translate('posm.columns.Bitrix_ID')
    },
    {
        type: 'switch',
        key: 'status',
        name: translate('posm.columns.status'),
        default_value: true
    }
];
const submit = (formData) => {
    if (props.updateSubmit) {
        props.updateSubmit(formData);
        return;
    }

    posmService.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('posm.messages.create_success'));
            openModal.value = false;
            emit('close');
            return;
        }
        messageError(translate('posm.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}
</script>
