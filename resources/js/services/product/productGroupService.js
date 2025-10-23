import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class productGroupService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.PRODUCT_GROUP_LIST, params).then(({data}) => {
            return data;
        })
    }
    async create(params) {
        return await axiosPost(ApiPathConstant.PRODUCT_GROUP_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail($id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.PRODUCT_GROUP_DETAIL, {id: $id})).then(({data}) => {
            return data ?? {};
        })
    }

    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PRODUCT_GROUP_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }
    async activate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PRODUCT_GROUP_ACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }

    async deactivate(id) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.PRODUCT_GROUP_DEACTIVATE, {id: id})).then((data) => {
            return data;
        })
    }
}
