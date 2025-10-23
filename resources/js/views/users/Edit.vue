<template>
    <create-user-component
        :page-title="$t('user.title_edit')"
        :user="user"
        :errors="errors"
        :update-user="submit"
        :disabled-field="disabledField"
        v-if="isLoadingComplete()"
    ></create-user-component>
</template>

<script setup>
import {ref} from "vue";
import CreateUserComponent from '@/views/users/Create.vue';
import {translate} from "@/helpers/commonHelper.js";
import {getCurrentRouteParams} from "@/helpers/routeHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import {isEmptyObject} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import router from "@/router/index.js";
import {useLoading} from "@/composables/loading.js";
import UserService from "@/services/system/userService.js";

const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const userId = getCurrentRouteParams('id');
const user = ref({});
const errors = ref({});
const disabledField = ['username'];

const userService = new UserService();
const getDetailUser = () => {
    setLoading();
    userService.detail(userId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        data.role = data.roles.map(item => item.id);
        data.department = data.groups?.[0]?.id ?? null;
        user.value = data;
        setLoadingComplete();
    })
}
getDetailUser();

const submit = (formData) => {
    setLoading();
    userService.update(userId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('user.messages.update_success'));
            router.back();
            return;
        }
        messageError(translate('user.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}
</script>
