<template>
    <create-province
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="province"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import ProvinceService from "@/services/address/provinceService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreateProvince from "@/views/master-data/provinces/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const provinceService = new ProvinceService();
const props = defineProps({
    title: {
        type: String,
        default: translate('province.title_edit')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    provinceId: {
        type: Number,
        default: 0
    },

});
const province = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailProvince = () => {
    setLoading();
    provinceService.detail(props.provinceId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.status = data.status ? true : false;
        province.value = data;
        setLoadingComplete();
    })
}
getDetailProvince();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    provinceService.update(props.provinceId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('province.messages.update_success'));
            handleCloseModal();
            return;
        }
        messageError(translate('province.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}

</script>
