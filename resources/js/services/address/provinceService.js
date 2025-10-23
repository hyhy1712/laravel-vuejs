import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class ProvinceService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.PROVINCE_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_PROVINCE, params, {}, true, false).then(({data}) => {
            return data;
        })
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.PROVINCE_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail($id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.PROVINCE_DETAIL, {id: $id})).then(({data}) => {
            return data ?? {};
        })
    }

    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PROVINCE_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }
    async activate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PROVINCE_ACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }

    async deactivate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PROVINCE_DEACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }
}
