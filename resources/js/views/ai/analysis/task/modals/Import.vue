<template>
    <div>
        <a-modal
            v-model:open="openModal"
            @ok="submit"
            @cancel="cancel"
            :title="$t('ai.analysis.task.modals.import.title')"
        >
            <div class="mt-3">
                <a-form :model="formData" :label-col="{ span: 6 }" :wrapper-col="{ span: 18 }" labelAlign="left">
                    <a-form-item v-bind="formItem('file')">
                        <input type="file" ref="inputFile" @change="changeFile" accept=".csv,.xlsx"/>
                    </a-form-item>
                    <a-form-item v-bind="formItem('template', {'required': false})">
                        <a :href="getStorageUrl('template/template_ai_analysis_task.xlsx')">template_import.xlsx</a>
                    </a-form-item>
                    <a-form-item v-bind="formItem('task')">
                        <a-input v-model:value="formData.task"/>
                    </a-form-item>
                    <a-form-item v-bind="formItem('problem_id')">
                        <select-ai-analysis-problem @update:value="changeProblem" v-model:value="formData.problem_id"/>
                    </a-form-item>
                </a-form>
            </div>
        </a-modal>
    </div>
</template>

<script setup>

import {defineModel, ref, watch, reactive, defineEmits} from "vue";
import SelectAiAnalysisProblem from "@/components/inputs/selects/SelectAiAnalysisProblem.vue";
import {objectToFormData, translate, getStorageUrl} from "@/helpers/commonHelper.js";
import AiAnalysisTaskService from "@/services/ai/aiAnalysisTaskService.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import {useErrorNormalizerWatch} from "@/composables/useErrorNormalizerWatch.js";

const defaultFormData = {
    file: null,
    task: null,
    problem_id: null,
};
const labelKeys = {
    file: 'ai.analysis.task.modals.import.input.file',
    task: 'ai.analysis.task.modals.import.input.task',
    problem_id: 'ai.analysis.task.modals.import.input.problem',
    template: 'ai.analysis.task.modals.import.input.template'
}

const openModal = defineModel('open');
const emit = defineEmits(['reload-data'])
const inputFile = ref();
const formData = reactive({...defaultFormData})
const formDataErrors = ref({});
const formDataErrorsNormalized = ref({});

const aiAnalysisTaskService = new AiAnalysisTaskService();

const formItem = (name, option = {}) => ({
    label: translate(labelKeys[name]),
    required: option.required ?? true,
    validateStatus: formDataErrors.value[name] ? 'error' : undefined,
    help: formDataErrorsNormalized.value[name] || undefined,
})

const changeFile = (e) => {
    formData.file = e.target.files[0];
}

const changeProblem = (value) => {
    formData.problem_id = value;
};

const submit = () => {
    aiAnalysisTaskService.import(objectToFormData(formData)).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('ai.analysis.task.modals.import.messages.success'));
            cancel();
            emit('reload-data');
            return;
        }
        messageError(translate('ai.analysis.task.modals.import.messages.fail'));
        formDataErrors.value = data.data ?? {};
    })
}

const cancel = () => {
    openModal.value = false;
    Object.assign(formData, defaultFormData);
    formDataErrors.value = {};
}

watch(openModal, (value) => {
    if (value === true) {
        if (inputFile.value) {
            inputFile.value.value = ''
        }
    }
});

useErrorNormalizerWatch(formDataErrors, formDataErrorsNormalized);

</script>
