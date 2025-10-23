<template>
    <create-package
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="packages"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import PackageServices from "@/services/product/packageServices.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreatePackage from "@/views/master-data/packages/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const packageServices = new PackageServices();
const props = defineProps({
    title: {
        type: String,
        default: translate('packages.title_edit')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    packageId: {
        type: Number,
        default: 0
    },

});
const packages = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailPackage = () => {
    setLoading();
    packageServices.detail(props.packageId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.is_active = data.is_active ? true : false;
        packages.value = data;
        setLoadingComplete();
    })
}
getDetailPackage();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    packageServices.update(props.packageId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('packages.messages.update_success'));
            handleCloseModal();
            return;
        }
        messageError(translate('packages.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}

</script>
