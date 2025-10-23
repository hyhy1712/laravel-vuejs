import {translate} from "@/helpers/commonHelper.js";
import permissionConstant from "@/constants/permissionConstant.js";
import routeNameConstant from "@/constants/routeNameConstant.js";

const MASTER_DATA_VIEW_CONFIG = [
    {
        title: translate('province.title'),
        permission: permissionConstant.PROVINCE_VIEW,
        route: routeNameConstant.PROVINCE_VIEW,
    },
    {
        title: translate('district.title'),
        permission: permissionConstant.DISTRICT_VIEW,
        route: routeNameConstant.DISTRICT_VIEW,
    },
    {
        title: translate('posm.title'),
        permission: permissionConstant.POSMS_VIEW,
        route: routeNameConstant.POSMS_VIEW,
    },
    {
        title: translate('categories.title'),
        permission: permissionConstant.CATEGORIES_VIEW,
        route: routeNameConstant.CATEGORIES_VIEW,
    },
    {
        title: translate('campaigns.title'),
        permission: permissionConstant.CAMPAIGN_VIEW,
        route: routeNameConstant.CAMPAIGN_VIEW,
    },
    {
        title: translate('product-group.title'),
        permission: permissionConstant.PRODUCT_GROUP_VIEW,
        route: routeNameConstant.PRODUCT_GROUP_VIEW,
    },
    {
        title: translate('packages.title'),
        permission: permissionConstant.PACKAGES_VIEW,
        route: routeNameConstant.PACKAGES_VIEW,
    },
];

export default MASTER_DATA_VIEW_CONFIG;
