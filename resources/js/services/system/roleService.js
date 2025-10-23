import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class RoleService {
    static ACTIVE = 1;
    static DEACTIVATE = 0;

    async getOptions() {
        return await axiosGet(ApiPathConstant.OPTIONS_ROLES).then(({data}) => {
            return data;
        })
    }

    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.ROLE_LIST, params).then(({data}) => {
            return data;
        })
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.ROLE_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail(id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.ROLE_DETAIL, {id: id})).then(({data}) => {
            return data ?? {};
        })
    }

    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.ROLE_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }

    async activate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.ROLE_ACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }

    async deactivate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.ROLE_DEACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }


}
