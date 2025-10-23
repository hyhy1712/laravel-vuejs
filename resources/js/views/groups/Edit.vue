<template>
    <create-group-component
        :page-title="$t('group.title_edit')"
        :group="group"
        :errors="errors"
        :update-group="submit"
        v-if="isLoadingComplete()"
    ></create-group-component>
</template>

<script setup>
import {ref} from "vue";
import CreateGroupComponent from '@/views/groups/Create.vue';
import {translate} from "@/helpers/commonHelper.js";
import {getCurrentRouteParams} from "@/helpers/routeHelper.js";
import {throwNotFoundModelException} from "@/helpers/exceptionHelper.js";
import {isEmptyObject} from "@/helpers/commonHelper.js";
import {isSuccessRequest} from "@/helpers/axiosHelper.js";
import {messageError, messageSuccess} from "@/helpers/messageHelper.js";
import router from "@/router/index.js";
import {useLoading} from "@/composables/loading.js";
import GroupService from "@/services/groupService.js";
import RouteNameConstant from "@/constants/routeNameConstant.js";

const {isLoadingComplete, setLoading, setLoadingComplete} = useLoading();
const groupId = getCurrentRouteParams('id');
const group = ref({});
const errors = ref({});

const groupService = new GroupService();
const getDetailUser = () => {
    setLoading();
    groupService.detail(groupId).then((data) => {
        if (isEmptyObject(data)) {
            throwNotFoundModelException();
        }
        group.value = data;
        setLoadingComplete();
    })
}
getDetailUser();

const submit = (formData) => {
    setLoading();
    groupService.update(groupId, formData).then((data) => {
        if (isSuccessRequest(data)) {
            messageSuccess(translate('group.messages.update_success'));
            router.push({name: RouteNameConstant.GROUP_VIEW});
            return;
        }
        messageError(translate('group.messages.update_fail'));
        errors.value = data.data ?? {};
        setLoadingComplete();
    })
}
</script>
