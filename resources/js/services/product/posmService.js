import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class PosmService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.PRODUCT_POSM_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_PRODUCT_POSM, params).then(({data}) => {
            return data;
        })
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.PRODUCT_POSM_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail($id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.PRODUCT_POSM_DETAIL, {id: $id})).then(({data}) => {
            return data ?? {};
        })
    }

    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PRODUCT_POSM_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }
    async activate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PRODUCT_POSM_ACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }

    async deactivate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PRODUCT_POSM_DEACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }
}
