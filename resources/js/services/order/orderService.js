import {axiosGet, axiosPatch, axiosPut, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class OrderService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.ORDER_LIST, params).then(({data}) => {
            return data;
        })
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.ORDER_CREATE, params).then((data) => {
            return data;
        })
    }

    async detail(id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.ORDER_DETAIL, {id: id})).then(({data}) => {
            return data ?? {};
        })
    }

    async close(ids) {
        return await axiosPut(ApiPathConstant.ORDER_CLOSE, ids).then((data) => {
            return data;
        })
    }

    async export(params) {
        return await axiosPost(ApiPathConstant.ORDER_EXPORT, params).then((data) => {
            return data;
        })
    }
    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.ORDER_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }

    async updateShippingUnit(params) {
        return await axiosPut(ApiPathConstant.ORDER_UPDATE_SHIPPING_UNIT, params).then((data) => {
            return data;
        })
    }

    async showPDF(id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.ORDER_SHOW_PDF, {id: id})).then(({data}) => {
            return data ?? {};
        })
    }

    async showMultiplePDF(ids = []) {
        return await axiosGet(ApiPathConstant.ORDER_SHOW_MULTIPLE_PDF, {ids: ids}).then(({data}) => {
            return data;
        })
    }

    async generateShipCode(userId) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.ORDER_GENERATE_SHIP_CODE, {user_id: userId})).then(({data}) => {
            return data ?? {};
        })
    }

}
