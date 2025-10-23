import { axiosGet, axiosPatch, axiosPost } from "@/helpers/axiosHelper.js";
import { buildApiPathWithParams } from "@/helpers/commonHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";

export default class CampaignService {
    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.CAMPAIGN_LIST, params).then(({data}) => {
            return data;
        })
    }
    async getOption(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_CAMPAIGN, params).then(({data}) => {
            return data;
        })
    }
    async create(params) {
        return await axiosPost(ApiPathConstant.CAMPAIGN_CREATE, params).then(
            (data) => {
                return data;
            }
        );
    }

    async detail($id) {
        return await axiosGet(
            buildApiPathWithParams(ApiPathConstant.CAMPAIGN_DETAIL, { id: $id })
        ).then(({ data }) => {
            return data ?? {};
        });
    }

    async update(id, params) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.CAMPAIGN_UPDATE, { id: id }),
            params
        ).then((data) => {
            return data;
        });
    }
    async activate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.CAMPAIGN_ACTIVATE, { id: id })
        ).then((data) => {
            return data;
        });
    }

    async deactivate(id) {
        return await axiosPatch(
            buildApiPathWithParams(ApiPathConstant.CAMPAIGN_DEACTIVATE, {
                id: id,
            })
        ).then((data) => {
            return data;
        });
    }
}
