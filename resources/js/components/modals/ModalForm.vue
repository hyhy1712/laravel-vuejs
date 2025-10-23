<template>
    <div>
        <a-modal
            v-model:open="openModal"
            :title="title"
            @ok="handleSubmit"
            @cancel="handleCancel"
        >
            <p v-html="content"></p>
            <a-card class="p-2">
                <app-form
                    :fields="fieldsModelForm"
                    :errors="errorsModelForm"
                    :source-data="formData"
                    :submit="handleSubmit"
                    :cancel="handleCancel"
                    :class-wrapper-form-item="classWrapperFormItem"
                    :class-form-item="classFormItem"
                    :has-cancel="false"
                    :has-submit="false"
                />
            </a-card>
        </a-modal>
    </div>
</template>

<script setup>
import { defineProps, ref} from 'vue';
import AppForm from "@/components/views/AppForm.vue";

const props = defineProps({
    title: {
        type: String,
        default: ""
    },
    content: {
        type: String,
        default: ""
    },
    fieldsModelForm: {
        type: Array,
        default: () => []
    },
    errorsModelForm: {
        type: Object,
        default: () => ({})
    },
    dataModelForm: {
        type: [Array, Object],
        default: () => []
    },
    submit: {
        type: Function,
        required: true
    },
    widthModel: {
        type: String,
        default: ""
    },
    classWrapperFormItem: {
        type: String,
        default: ""
    },
    classFormItem: {
        type: String,
        default: ""
    }
});
const emit = defineEmits(['close'])

const openModal = defineModel('openModalForm');

const formData= ref(props.dataModelForm);

const resetForm = () => {
    props.fieldsModelForm.map((field) => {
        if (field.default_value != null) {
            props.dataModelForm[field.key] = field.default_value;
        } else {
            delete props.dataModelForm[field.key];
        }
    });
}
const handleSubmit = () => {
    props.submit(formData.value);
    resetForm();
};
const handleCancel = () => {
    openModal.value = false;
    resetForm();
    emit('close');
};
</script>
