import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class DistrictService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.DISTRICT_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_DISTRICT, params, {}, true, false).then(({data}) => {
            return data;
        })
    }


    async create(params) {
        return await axiosPost(ApiPathConstant.DISTRICT_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail($id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.DISTRICT_DETAIL, {id: $id})).then(({data}) => {
            return data ?? {};
        })
    }

    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.DISTRICT_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }
    async activate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.DISTRICT_ACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }

    async deactivate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.DISTRICT_DEACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }
}
