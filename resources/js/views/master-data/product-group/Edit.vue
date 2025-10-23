<template>
    <create-product-group
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="productGroup"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import ProductGroupService from "@/services/product/productGroupService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreateProductGroup from "@/views/master-data/product-group/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const productGroupService = new ProductGroupService();

const props = defineProps({
    title: {
        type: String,
        default: translate('categories.title_edit')
    },
    content: {
        type: String,
        default: ""
    },
    errors: {
        type: Object,
        default: {}
    },
    productGroupId: {
        type: Number,
        default: 0
    },

});

const productGroup = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailProductGroup = () => {
    setLoading();
    productGroupService.detail(props.productGroupId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        productGroup.value = data;
        setLoadingComplete();
    })
}
getDetailProductGroup();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    productGroupService.update(props.productGroupId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('categories.messages.update_success'));
            handleCloseModal();
            return;
        }
        messageError(translate('categories.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}

</script>
