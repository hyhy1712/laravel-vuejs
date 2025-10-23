import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class GroupService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.GROUP_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOptions(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_GROUP, params, {}, true, false).then(
            ({ data }) => {
                return data;
            }
        );
    }

    async create(params) {
        return await axiosPost(ApiPathConstant.GROUP_CREATE, params).then(
            (data) => {
                return data;
            }
        );
    }

    async detail($id) {
        return await axiosGet(
            buildApiPathWithParams(ApiPathConstant.GROUP_DETAIL, { id: $id })
        ).then(({ data }) => {
            return data ?? {};
        });
    }

    async update(id, params) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.GROUP_UPDATE, { id: id }),
            params
        ).then((data) => {
            return data;
        });
    }
    async activate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.GROUP_ACTIVATE, { id: id })
        ).then((data) => {
            return data;
        });
    }

    async deactivate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.GROUP_DEACTIVATE, {
                id: id,
            })
        ).then((data) => {
            return data;
        });
    }
}
