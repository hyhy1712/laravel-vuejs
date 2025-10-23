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
import CampaignService from "@/services/campaign/campaignService.js";
import CampaignsConstant from "@/constants/campaignsConstant.js";
import CommonConstant from "@/constants/commonConstant.js";

const districtService = new CampaignService();
const props = defineProps({
    title: {
        type: String,
        default: translate('campaigns.title_create')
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
        name: translate('campaigns.columns.name'),
        required: true
    },
    {
        type: 'text',
        key: 'code',
        name: translate('campaigns.columns.code'),
        required: true
    },
    {
        type: 'entity-select',
        key: 'source_type',
        entity: EntitySelectConstant.CAMPAIGN_ATTRIBUTE,
        name: translate('campaigns.columns.source_type'),
        valueType: 'number',
        required: true
    },
    {
        type: 'select',
        key: 'type',
        name: translate('campaigns.columns.type'),
        options: convertConstantObjectToDataSelect(CampaignsConstant.TYPE),
        valueType: "number",
        default_value: CampaignsConstant.ONLINE,
        required: true
    },
    {
        type: 'switch',
        key: 'is_active',
        name: translate('campaigns.columns.status'),
        default_value: true
    }
];
const submit = (formData) => {
    if (props.updateSubmit) {
        props.updateSubmit(formData);
        return;
    }

    districtService.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('campaigns.messages.create_success'));
            openModal.value = false;
            emit('close');
            return;
        }
        messageError(translate('campaigns.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}
</script>
