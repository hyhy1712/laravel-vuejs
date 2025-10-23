import {translate} from "@/helpers/commonHelper.js";


const ONLINE = 1;
const AGENCE = 2;

const TYPE = {
    [ONLINE]: translate('campaigns.type.online'),
    [AGENCE]: translate('campaigns.type.agencey')
};

export default {
    ONLINE,
    AGENCE,
    TYPE
};
