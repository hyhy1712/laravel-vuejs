<template>
    <div class="page-title">
        <h2><b>{{ pageTitle }}</b></h2>
    </div>

    <div class="page-content mt-3">
        <div class="page-content mt-3">
            <a-card class="p-2">
                <app-form
                    :fields="fields"
                    :errors="errors"
                    :source-data="group"
                    :submit="submit"
                    :cancel="cancel"
                    classWrapperFormItem="col-12 col-sm-8 d-flex flex-wrap"
                    classFormItem="col-12 col-sm-5 me-5"
                >
                </app-form>
            </a-card>
        </div>
    </div>
</template>

<script setup>
import {ref, defineProps} from "vue";
import router from "@/router/index.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageSuccess, messageError} from "@/helpers/messageHelper.js";
import {
    translate,
    cloneObject,
    convertConstantToDataSelect
} from "@/helpers/commonHelper.js";
import AppForm from "@/components/views/AppForm.vue";
import GroupService from "@/services/groupService.js";
import EntitySelectConstant from "@/constants/entitySelectConstant.js";
import GroupsConstant from "@/constants/groupsConstant.js";

const props = defineProps({
    pageTitle: {
        type: String,
        default: translate('group.title_create')
    },
    group: {
        type: Object,
        default: {}
    },
    errors: {
        type: Object,
        default: {}
    },
    updateGroup: {
        type: Function,
        default: null
    }
});

const errors = ref(cloneObject(props.errors));
let fields = [
    {
        type: 'text',
        key: 'name',
        name: translate('group.columns.name'),
        required: true,
    },
    {
        type: 'entity-select',
        key: 'parent_id',
        name: translate('group.columns.parent_id'),
        entity: EntitySelectConstant.GROUP,
        valueType: 'number'
    },
    {
        type: 'select',
        key: 'business_unit_type',
        name: translate('group.columns.business_unit_type'),
        options: convertConstantToDataSelect(GroupsConstant.BUSINESS_UNIT_TYPE_OPTIONS, "String"),
        valueType: "number",
        required: true
    },
    {
        type: 'number',
        key: 'bitrix_department_id',
        name: translate('group.columns.bitrix_department_id')
    },
    {
        type: 'entity-select',
        key: 'employee_ids',
        name: translate('group.columns.employee_ids'),
        entity: EntitySelectConstant.USER_SALE,
        valueType: 'number',
        multiple: true,
        maxTagCount:100,
        disabled:true
    },
    {
        type: 'switch',
        key: 'status',
        name: translate('group.columns.status'),
        valueType: "boolean",
        default_value: true,
        required: true
    },

];


const groupService = new GroupService();

const submit = (formData) => {
    if (props.updateGroup) {
        props.updateGroup(formData);
        return;
    }

    groupService.create(formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('group.messages.create_success'));
            router.push({name: RouteNameConstant.GROUP_VIEW});
            return;
        }
        messageError(translate('group.messages.create_fail'));
        errors.value = data.data ?? {};
    })
}

const cancel = () => {
    router.push({name: RouteNameConstant.GROUP_VIEW});
}
</script>
