import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";

export default class AiAnalysisProblemService {
    async getOptions(params = {}) {
        return await axiosGet(ApiPathConstant.OPTIONS_AI_ANALYSIS_PROBLEM, params).then(({data}) => {
            return data;
        })
    }
}
