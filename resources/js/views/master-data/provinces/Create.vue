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
import ProvinceService from "@/services/address/provinceService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";


const provinceService = new ProvinceService();
const props = defineProps({
    title: {
        type: String,
        default: translate('province.title_create')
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
        name: translate('province.columns.name'),
        required: true
    },
    {
        type: 'text',
        key: 'type',
        name: translate('province.columns.code'),
        required: true
    },
    {
        type: 'switch',
        key: 'status',
        name: translate('province.columns.status'),
        default_value: true
    }
];
const submit = (formData) => {
    if (props.updateSubmit) {
        props.updateSubmit(formData);
        return;
    }

    provinceService.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('province.messages.create_success'));
            openModal.value = false;
            emit('close');
            return;
        }
        messageError(translate('province.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}
</script>
