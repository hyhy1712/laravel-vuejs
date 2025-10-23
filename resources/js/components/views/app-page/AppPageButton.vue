<template>
    <div class="d-flex flex-wrap mt-2 mt-sm-0">
        <div class="d-sm-flex justify-content-between m-0 mb-sm-3 col-12 col-sm-12">
            <div class="row row-cols-sm-auto ms-0 me-0 d-flex gap-1 mt-1 mt-sm-0 col-sm-6">
                <button-dropdown
                    v-if="processedActionBulk.length > 0"
                    :button-label="$t('common.buttons.action')"
                    :menu-items="processedActionBulk"
                />
                <button-carousel v-if="actionCarousel" :size="sizeButton" :action-carousel="actionCarousel"/>
            </div>
            <div class="row row-cols-sm-auto ms-0 me-0 d-flex gap-1 mt-1 mt-sm-0">
                <button-add v-if="actionAdd" :size="sizeButton" @click="actionAdd"/>
                <button-refresh @click="actionRefresh"/>
                <button-import v-if="hasImport" :size="sizeButton" @click="handleClickImport"/>
                <button-export v-if="actionExport" :size="sizeButton" @click="isOpenModalExport = true"/>
            </div>
        </div>
    </div>
    <div>
        <model-form
            v-if="isOpenModalBulkForm"
            v-model:open-modal-form="isOpenModalBulkForm"
            @close="closeModalFormBulk"
            :title="modalFormConfig.label ?? ''"
            :fields-model-form="modalFormConfig.fields ?? []"
            :errors-model-form="errorsModelBulkForm"
            :submit="submitModalFormBulk"
        />
        <modal-export
            v-model:open="isOpenModalExport"
            :search-data="searchData"
            :submit="actionExport"
        />
        <modal-import
            v-model:open="isOpenModalImport"
            :submit="actionImport"
        />
    </div>
</template>

<script lang="jsx" setup>

import {computed, defineProps, defineModel, ref} from "vue";
import ButtonAdd from "@/components/buttons/ButtonAdd.vue";
import ButtonImport from "@/components/buttons/ButtonImport.vue";
import ButtonExport from "@/components/buttons/ButtonExport.vue";
import ButtonRefresh from "@/components/buttons/ButtonRefresh.vue";
import {translate} from "@/helpers/commonHelper.js";
import ButtonDropdown from "@/components/buttons/ButtonDropdown.vue";
import {modalConfirm} from "@/helpers/modalHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import ModalExport from "@/components/modals/ModalExport.vue";
import ModalImport from "@/components/modals/ModalImport.vue";
import ButtonCarousel from "@/components/buttons/ButtonCarousel.vue";
import ModelForm from "@/components/modals/ModalForm.vue";

const props = defineProps({
    sizeButton: {
        type: String,
        default: 'medium'
    },
    fetchData: {
        type: Function,
        required: true
    },
    actionAdd: {
        type: Function,
        default: null
    },
    actionExport: {
        type: Function,
        default: null
    },
    actionImport: {
        type: Function,
        default: null
    },
    actionBulk: {
        type: Array,
        default: []
    },
    actionCarousel: {
        type: Object,
        default: null
    },
    clickImport: {
        type: Function,
        default: null
    }
});

const selectedRow = defineModel('selectedRow');
const searchData = defineModel('searchData');

const isOpenModalExport = ref(false);
const isOpenModalImport = ref(false);
const isOpenModalBulkForm = ref(false);
const modalFormConfig = ref({});
const errorsModelBulkForm = ref({});

const actionRefresh = () => {
    props.fetchData();
}

const processedActionBulk = computed(() => {
    let actionBulk = props.actionBulk;
    let hasSelection = selectedRow.value.length > 0;

    actionBulk = actionBulk
        .filter(item => item.permission)
        .map(item => ({
            ...item,
            disabled: !hasSelection
        }))

    actionBulk = actionBulk.map(item => ({
        ...item,
        onAction: () => {
            if (item.fields) {
                // from modal bulk form
                modalFormConfig.value = {
                    ...item,
                    ids: selectedRow.value
                };
                isOpenModalBulkForm.value = true;
            } else {
                // from modal confirm
                modalConfirm(
                    translate('modals.common.title'),
                    getModalDescriptionBulk(item.description ?? null),
                    async () => {
                        const response = await item.onAction({ids: selectedRow.value});
                        if (item.onSuccess(response)) {
                            messageSuccess(item.messages.success ?? translate('modals.common.messages.success'));
                            props.fetchData();
                            resetSelectedRow();
                            return;
                        }
                        messageError(item.messages.error ?? translate('modals.common.messages.error'));
                    });
            }
        }
    }))

    return actionBulk;
})

const submitModalFormBulk = async (formData) => {
    try {
        const response = await modalFormConfig.value.onAction({
            ...formData,
            ids: modalFormConfig.value.ids,
        });

        if (modalFormConfig.value.onSuccess(response)) {
            messageSuccess(
                modalFormConfig.value.messages.success ??
                translate("modals.common.messages.success")
            );
            closeModalFormBulk();
            return;
        }

        errorsModelBulkForm.value = response.data ?? {};
        messageError(
            modalFormConfig.value.messages.error ??
            translate("modals.common.messages.error")
        );
    } catch (error) {
        console.error(error);
        messageError(
            modalFormConfig.value.messages.error ??
            translate("modals.common.messages.error")
        );
    }
}

const closeModalFormBulk = () => {
    errorsModelBulkForm.value = {};
    isOpenModalBulkForm.value = false;
    props.fetchData();
    return;
}

const getModalDescriptionBulk = (description) => {
    return description ?? translate('modals.common.description');
}

const resetSelectedRow = () => {
    selectedRow.value = [];
}

const hasImport = computed(() => {
    return props.actionImport || props.clickImport;
});

const handleClickImport = () => {
    if (props.clickImport) {
        props.clickImport();
        return;
    }
    isOpenModalExport.value = true;
}

</script>
