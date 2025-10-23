<template>
    <div>
        <a-modal
            v-model:open="openModal"
            @ok="submit"
            @cancel="cancel"
            :title="$t('modals.import.title')"
        >
            <div class="mt-3">
                <p v-html="$t('modals.import.content')"></p>
                <a-form>
                    <a-form-item :label="$t('modals.import.fields.file_path')">
                        <input type="file" ref="inputFile" @change="changeFile"/>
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
import {messageError, messageSuccess, messageWarning} from "@/helpers/messageHelper.js";
import {ref, watch} from "vue";

const openModal = defineModel('open');

const props = defineProps({
    submit: {
        type: Function
    }
});

const inputFile = ref();

const file = ref();
const changeFile = (e) => {
    file.value = e.target.files[0];
}

const submit = () => {
    if (!file.value) {
        messageWarning(translate('modals.import.messages.file_required'));
        return;
    }

    modalConfirm(translate('modals.import.title'), translate('modals.import.confirm'), () => {
        const formData = new FormData();
        formData.append('file', file.value);

        props.submit(formData).then((response) => {
            if (isSuccessRequest(response)) {
                messageSuccess(translate('modals.import.messages.import_success'));
                openModal.value = false;
            } else {
                messageError(translate('modals.import.messages.import_error'));
            }
        });

    });
}

const cancel = () => {
    openModal.value = false;
}

watch(openModal, (value) => {
    if (value === true) {
        if (inputFile.value) {
            inputFile.value.value = ''
        }
    }
});

</script>
