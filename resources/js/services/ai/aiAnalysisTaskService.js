import {axiosGet, axiosPatch, axiosPost} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";
import {translate} from "@/helpers/commonHelper.js";

export default class AiAnalysisTaskService {
    static STATUS_PROCESSING = 'PROCESSING';
    static STATUS_DONE = 'DONE';

    static STATUS = new Map([
        [this.STATUS_PROCESSING, translate('ai.analysis.task.column_values.status.processing')],
        [this.STATUS_DONE, translate('ai.analysis.task.column_values.status.done')]
    ]);

    async getList(params = {}) {
        return await axiosGet(ApiPathConstant.AI_ANALYSIS_TASK_LIST, params).then(({data}) => {
            return data;
        })
    }

    async import(params = {}) {
        return await axiosPost(ApiPathConstant.AI_ANALYSIS_TASK_IMPORT, params).then((data) => {
            return data;
        })
    }

    async export(id) {
        return await axiosPost(ApiPathConstant.AI_ANALYSIS_TASK_EXPORT, {'id': id}).then((data) => {
            return data;
        })
    }
}
