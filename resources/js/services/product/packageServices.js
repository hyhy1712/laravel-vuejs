import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {buildApiPathWithParams} from "@/helpers/commonHelper.js";

export default class PackageServices {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.PACKAGE_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_PACKAGE, params).then(({data}) => {
            return data;
        })
    }
    async create(params) {
        return await axiosPost(ApiPathConstant.PACKAGE_CREATE, params).then(
            (data) => {
                return data;
            }
        );
    }

    async detail($id) {
        return await axiosGet(
            buildApiPathWithParams(ApiPathConstant.PACKAGE_DETAIL, { id: $id })
        ).then(({ data }) => {
            return data ?? {};
        });
    }

    async update(id, params) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.PACKAGE_UPDATE, { id: id }),
            params
        ).then((data) => {
            return data;
        });
    }
    async activate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.PACKAGE_ACTIVATE, { id: id })
        ).then((data) => {
            return data;
        });
    }

    async deactivate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.PACKAGE_DEACTIVATE, {
                id: id,
            })
        ).then((data) => {
            return data;
        });
    }
}
