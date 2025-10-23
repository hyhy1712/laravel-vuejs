<template>
    <create-posm
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="posm"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import PosmService from "@/services/product/posmService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreatePosm from "@/views/master-data/posms/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const posmService = new PosmService();
const props = defineProps({
    title: {
        type: String,
        default: translate('posm.title_edit')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    posmId: {
        type: Number,
        default: 0
    },

});
const posm = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailPosm = () => {
    setLoading();
    posmService.detail(props.posmId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.status = data.status ? true : false;
        posm.value = data;
        setLoadingComplete();
    })
}
getDetailPosm();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    posmService.update(props.posmId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('posm.messages.update_success'));
            handleCloseModal();
            return;
        }
        messageError(translate('posm.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}

</script>
