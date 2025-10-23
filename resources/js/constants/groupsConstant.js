const EDUPIA = 1;
const TUTOR = 2;
const BABILALA = 3;
const IELTS = 4;
const OFFLINE = 5;
const DU_AN = 6;
const UNI_CLASS = 7;

const BUSINESS_UNIT_TYPE = {
    [EDUPIA]: 'EDUPIA',
    [TUTOR]: 'TUTOR',
    [BABILALA]: 'BABILALA',
    [IELTS]: 'IELTS',
    [OFFLINE]: 'OFFLINE',
    [DU_AN]: 'DỰ ÁN',
    [UNI_CLASS]: 'UNI CLASS',
};

const BUSINESS_UNIT_TYPE_OPTIONS = new Map([
    [EDUPIA, 'EDUPIA'],
    [UNI_CLASS, 'UNI CLASS']
]);

export default {
    EDUPIA,
    TUTOR,
    BABILALA,
    IELTS,
    OFFLINE,
    DU_AN,
    UNI_CLASS,
    BUSINESS_UNIT_TYPE,
    BUSINESS_UNIT_TYPE_OPTIONS,
};
