import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class UserService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.USER_LIST, params).then(({data}) => {
            return data;
        })
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.USER_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail($id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.USER_DETAIL, {id: $id})).then(({data}) => {
            return data ?? {};
        })
    }

    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.USER_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }

    async export(params) {
        return await axiosPost(ApiPathConstant.USER_EXPORT, params).then((data) => {
            return data;
        })
    }

    async import(params) {
        return await axiosPost(ApiPathConstant.USER_IMPORT, params).then((data) => {
            return data;
        })
    }

    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_USER, params, {}, true, false).then(({data}) => {
            return data;
        })
    }

}
