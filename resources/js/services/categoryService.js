import {axiosGet, axiosPost, axiosPatch} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import { buildApiPathWithParams } from "@/helpers/commonHelper.js";

export default class CategoryService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.CATEGORY_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_CATEGORY, params).then(
            ({ data }) => {
                return data;
            }
        );
    }
    async create(params) {
        return await axiosPost(ApiPathConstant.CATEGORY_CREATE, params).then(
            (data) => {
                return data;
            }
        );
    }

    async detail($id) {
        return await axiosGet(
            buildApiPathWithParams(ApiPathConstant.CATEGORY_DETAIL, { id: $id })
        ).then(({ data }) => {
            return data ?? {};
        });
    }

    async update(id, params) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.CATEGORY_UPDATE, { id: id }),
            params
        ).then((data) => {
            return data;
        });
    }
    async activate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.CATEGORY_ACTIVATE, { id: id })
        ).then((data) => {
            return data;
        });
    }

    async deactivate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.CATEGORY_DEACTIVATE, {
                id: id,
            })
        ).then((data) => {
            return data;
        });
    }
}
