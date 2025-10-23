<template>
    <create-category
        v-model:open-modal-form="openModal"
        @close="handleCloseModal"
        :title="title"
        :data="category"
        :errors="errors"
        :update-submit="submit"
        v-if="isLoadingComplete()"
    />
</template>

<script setup>
import {ref, defineProps, defineEmits} from "vue";

import {translate, cloneObject, isEmptyObject} from "@/helpers/commonHelper.js";
import CategoryService from "@/services/categoryService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import CreateCategory from "@/views/master-data/categories/Create.vue";
import {useLoading} from "@/composables/loading.js";

const openModal = defineModel('openModalForm');
const emit = defineEmits(['close']);
const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const categoryService = new CategoryService();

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
    categoryId: {
        type: Number,
        default: 0
    },

});

const category = ref({});
const errors = ref(cloneObject(props.errors));

const getDetailCategory = () => {
    setLoading();
    categoryService.detail(props.categoryId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.status = data.status ? true : false;
        category.value = data;
        setLoadingComplete();
    })
}
getDetailCategory();
const handleCloseModal = () => {
    openModal.value = false;
    emit('close');
};
const submit = (formData) => {
    setLoading();
    categoryService.update(props.categoryId, formData).then((data) => {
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
