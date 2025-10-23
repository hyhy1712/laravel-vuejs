import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class DeliveryNoteService {

    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.DELIVERY_NOTE_LIST, params).then(({data}) => {
            return data;
        })
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.DELIVERY_NOTE_CREATE, params).then((data) => {
            return data;
        })
    }
    async detail($id) {
        return await axiosGet(buildApiPathWithParams(ApiPathConstant.DELIVERY_NOTE_DETAIL, {id: $id})).then(({data}) => {
            return data ?? {};
        })
    }
    async update(id, params) {
        return await axiosPatch(buildApiPathWithParams(ApiPathConstant.DELIVERY_NOTE_UPDATE, {id: id}), params).then((data) => {
            return data;
        })
    }
}
