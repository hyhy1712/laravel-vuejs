<template>
    <create-district
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="district"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import DistrictService from "@/services/address/districtService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreateDistrict from "@/views/master-data/districts/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const districtService = new DistrictService();
const props = defineProps({
    title: {
        type: String,
        default: translate('district.title_edit')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    districtId: {
        type: Number,
        default: 0
    },

});
const district = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailDistrict = () => {
    setLoading();
    districtService.detail(props.districtId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.status = data.status ? true : false;
        district.value = data;
        setLoadingComplete();
    })
}
getDetailDistrict();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    districtService.update(props.districtId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('district.messages.update_success'));
            handleCloseModal();
            return;
        }
        messageError(translate('district.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}

</script>
