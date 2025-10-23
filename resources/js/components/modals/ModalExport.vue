<template>
    <div>
        <a-modal
            v-model:open="openModal"
            @ok="submit"
            @cancel="cancel"
            :title="$t('modals.export.title')"
        >
            <div class="mt-3">
                <p v-html="$t('modals.export.content')"></p>
                <a-form>
                    <a-form-item :label="$t('modals.export.fields.file_extension')">
                        <a-select v-model:value="fileExtension" :options="fileExtensions"
                                  @change="changeSelectFileExtension"/>
                    </a-form-item>
                </a-form>
            </div>
        </a-modal>
    </div>
</template>

<script setup>

import {defineModel, defineProps} from "vue";
import {modalConfirm} from "@/helpers/modalHelper.js";
import {translate} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {ref} from "vue";

const props = defineProps({
    submit: {
        type: Function
    },
    searchData: {
        type: Object
    }
});

const openModal = defineModel('open');

const fileExtensions = [
    {
        label: 'XLSX',
        value: 'XLSX',
    },
    {
        label: 'XLS',
        value: 'XLS',
    },
    {
        label: 'CSV',
        value: 'CSV',
    },
];

const fileExtension = ref('XLSX');

const changeSelectFileExtension = (value) => {
    fileExtension.value = value;
}

const submit = () => {
    modalConfirm(translate('modals.export.title'), translate('modals.export.confirm'), () => {

        const params = {
            filter: props.searchData,
            file_extension: fileExtension.value
        }
        props.submit(params).then((response) => {
            if (isSuccessRequest(response)) {
                messageSuccess(translate('modals.export.messages.export_success'));
                openModal.value = false;
            } else {
                messageError(translate('modals.export.messages.export_error'));
            }
        });

    });
}

const cancel = () => {
    openModal.value = false;
}

</script>
