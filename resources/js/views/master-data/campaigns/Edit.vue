<template>
    <create-campaign
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="campaign"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import CampaignService from "@/services/campaign/campaignService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreateCampaign from "@/views/master-data/campaigns/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const campaignService = new CampaignService();
const props = defineProps({
    title: {
        type: String,
        default: translate('campaigns.title_edit')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    campaignId: {
        type: Number,
        default: 0
    },

});
const campaign = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailCampaign = () => {
    setLoading();
    campaignService.detail(props.campaignId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.is_active = data.is_active ? true : false;
        campaign.value = data;
        setLoadingComplete();
    })
}
getDetailCampaign();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    campaignService.update(props.campaignId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('campaigns.messages.update_success'));
            handleCloseModal();
            return;
        }
        messageError(translate('campaigns.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}

</script>
