import {translate} from "@/helpers/commonHelper.js";

const PROVINCE_STATUS_ACTIVE = 1;
const PROVINCE_STATUS_INACTIVE = 0;
const DISTRICT_STATUS_ACTIVE = 1;
const DISTRICT_STATUS_INACTIVE = 0;
const USER_STATUS_ACTIVE = 1;
const USER_STATUS_DEACTIVATE = 0;
const POSM_STATUS_ACTIVE = 1;
const POSM_STATUS_INACTIVE = 0;
const CATEGORIES_STATUS_ACTIVE = 1;
const CATEGORIES_STATUS_INACTIVE = 0;
const CAMPAIGN_STATUS_ACTIVE = 1;
const CAMPAIGN_STATUS_INACTIVE = 0;
const PRODUCT_GROUP_STATUS_ACTIVE = 1;
const PRODUCT_GROUP_STATUS_INACTIVE = 0;
const PACKAGE_STATUS_ACTIVE = 1;
const PACKAGE_STATUS_INACTIVE = 0;
const GROUP_STATUS_ACTIVE = 1;
const GROUP_STATUS_INACTIVE = 0;
const STATUS_ACTIVE = 1;
const STATUS_INACTIVE = 0;



const PROVINCE_STATUS = new Map([
    [PROVINCE_STATUS_ACTIVE, 'Kích hoạt'],
    [PROVINCE_STATUS_INACTIVE, 'Hủy kích hoạt']
]);

const DISTRICT_STATUS = new Map([
    [DISTRICT_STATUS_ACTIVE, 'Kích hoạt'],
    [DISTRICT_STATUS_INACTIVE, 'Hủy kích hoạt']
]);

const USER_STATUS = new Map([
    [USER_STATUS_ACTIVE, 'Kích hoạt'],
    [USER_STATUS_DEACTIVATE, 'Hủy kích hoạt']
]);

const POSM_STATUS = new Map([
    [POSM_STATUS_ACTIVE, 'Kích hoạt'],
    [POSM_STATUS_INACTIVE, 'Hủy kích hoạt']
]);

const CATEGORIES_STATUS = new Map([
    [CATEGORIES_STATUS_ACTIVE, 'Kích hoạt'],
    [CATEGORIES_STATUS_INACTIVE, 'Hủy kích hoạt']
]);

const CAMPAIGN_STATUS = new Map([
    [CAMPAIGN_STATUS_ACTIVE, 'Kích hoạt'],
    [CAMPAIGN_STATUS_INACTIVE, 'Hủy kích hoạt']
]);

const PRODUCT_GROUP_STATUS = new Map([
    [PRODUCT_GROUP_STATUS_ACTIVE, 'Kích hoạt'],
    [PRODUCT_GROUP_STATUS_INACTIVE, 'Hủy kích hoạt']
]);

const GROUP_STATUS = new Map([
    [GROUP_STATUS_ACTIVE, 'Kích hoạt'],
    [GROUP_STATUS_INACTIVE, 'Hủy kích hoạt']
]);
const PACKAGE_STATUS = new Map([
    [PACKAGE_STATUS_ACTIVE, 'Kích hoạt'],
    [PACKAGE_STATUS_INACTIVE, 'Hủy kích hoạt']
]);


const CALL_CENTER = new Map([
    [1, 'ccsip.educa.vn'],
    [2, 'ccsip02.educa.vn'],
    [3, 'ccgw01.educa.vn'],
    [4, 'ccgw02.educa.vn']
]);

const REGIONS = new Map([
    [1, translate('order.regions.north')],
    [2, translate('order.regions.central_region')],
    [3, translate('order.regions.southern_region')]
]);

export default {
    GROUP_STATUS,
    GROUP_STATUS_ACTIVE,
    GROUP_STATUS_INACTIVE,
    PACKAGE_STATUS_ACTIVE,
    PACKAGE_STATUS_INACTIVE,
    PACKAGE_STATUS,
    PRODUCT_GROUP_STATUS_ACTIVE,
    PRODUCT_GROUP_STATUS_INACTIVE,
    PRODUCT_GROUP_STATUS,
    CAMPAIGN_STATUS_ACTIVE,
    CAMPAIGN_STATUS_INACTIVE,
    CAMPAIGN_STATUS,
    CATEGORIES_STATUS_ACTIVE,
    CATEGORIES_STATUS_INACTIVE,
    CATEGORIES_STATUS,
    POSM_STATUS_ACTIVE,
    POSM_STATUS_INACTIVE,
    DISTRICT_STATUS_ACTIVE,
    DISTRICT_STATUS_INACTIVE,
    USER_STATUS_ACTIVE,
    USER_STATUS_DEACTIVATE,
    PROVINCE_STATUS_INACTIVE,
    PROVINCE_STATUS_ACTIVE,
    PROVINCE_STATUS,
    DISTRICT_STATUS,
    USER_STATUS,
    POSM_STATUS,
    CALL_CENTER,
    REGIONS,
    STATUS_ACTIVE,
    STATUS_INACTIVE
};
