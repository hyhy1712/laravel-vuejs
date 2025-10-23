import {axiosGet, axiosPost, axiosPatch} from "@/helpers/axiosHelper.js";
import ApiPathConstant from "@/constants/apiPathConstant.js";

export default class PermissionService {
    async getList() {
        return await axiosGet(ApiPathConstant.PERMISSION_LIST).then(({data}) => {
            return data ?? {};
        })
    }

    async getModuleGroups() {
        return await axiosGet(ApiPathConstant.PERMISSION_MODULE_GROUPS).then(({data}) => {
            return data ?? {};
        })
    }

}
