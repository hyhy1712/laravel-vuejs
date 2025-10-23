<template>
    <create-role-component
        :page-title="$t('role.title_edit')"
        :role="role"
        :errors="errors"
        :update-role="submit"
        v-if="isLoadingComplete()"
    ></create-role-component>
</template>

<script setup>
import {ref} from "vue";
import CreateRoleComponent from '@/views/roles/Create.vue';
import {translate} from "@/helpers/commonHelper.js";
import {getCurrentRouteParams} from "@/helpers/routeHelper.js";
import RoleService from "@/services/system/roleService.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import {isEmptyObject} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import router from "@/router/index.js";
import {useLoading} from "@/composables/loading.js";

const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const roleId = getCurrentRouteParams('id');
const role = ref({});
const errors = ref({});

const roleService = new RoleService();
const getDetailRole = () => {
    setLoading();
    roleService.detail(roleId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        role.value = data;
        role.value.permissions = data.permissions.map(item => item.id);
        setLoadingComplete();
    })
}
getDetailRole();

const submit = (formData) => {
    setLoading();
    roleService.update(roleId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('role.messages.update_success'));
            router.back();
            return;
        }
        messageError(translate('role.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}
</script>
