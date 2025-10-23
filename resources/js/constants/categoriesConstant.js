import {translate} from "@/helpers/commonHelper.js";

const BABILALA = "BABILALA";
const EDUPIA_KID = "EDUPIA KID";
const EDUPIA_TIEU_HOC = "EDUPIA TIỂU HỌC";
const EDUPIA_CLASS_TOAN = "Edupia Class - Toán";
const EDUPIA_CLASS_TV = "Edupia Class - Tiếng Việt";
const EDUPIA_CLASS_TA = "Edupia Class - Tiếng Anh";
const EDUPIA_THCS = "EDUPIA THCS";
const TOAN_TIEU_HOC = "Toán tiền tiểu học";
const TV_TIEN_TIEU_HOC = "Tiếng Việt Tiền tiểu học";
const TA_TIEN_TIEU_HOC = "Tiếng Anh Tiền tiểu học";
const BABI_CLASS = "Babi Class";
const MOBIENGLISH = "MOBIENGLISH";
const EDUPIA_MASS_CLASS = "Edupia Mass Class";
const EDUPIA_TUTOR_PRO = "Edupia Tutor Pro 1 - 6";
const EDUPIA_CENTER = "Edupia Center Regular";
const EDUPIA_TEEN = "EDUPIA TEEN";
const UNICLASS = "UNICLASS";
const TUTOR_VIP_4SKILL = "Tutor Vip 1-1 4 Kỹ năng";
const TUTOR_VIP_GIAOTIEP = "Tutor Vip 1-1 Giao tiếp";
const TUTOR_VIP_NGUPHAP = "Tutor Vip 1-1 Ngữ pháp";
const AICLASS_SPEAK = "aiclass_speak";
const AICLASS_PRACTICE = "aiclass_practice";
const EDUPIA_CLUB = "edupia_club";

const PRODUCT_GROUP = {
    BABILALA,
    EDUPIA_KID,
    EDUPIA_TIEU_HOC,
    EDUPIA_CLASS_TOAN,
    EDUPIA_CLASS_TV,
    EDUPIA_CLASS_TA,
    EDUPIA_THCS,
    TOAN_TIEU_HOC,
    TV_TIEN_TIEU_HOC,
    TA_TIEN_TIEU_HOC,
    BABI_CLASS,
    MOBIENGLISH,
    EDUPIA_MASS_CLASS,
    EDUPIA_TUTOR_PRO,
    EDUPIA_CENTER,
    EDUPIA_TEEN,
    UNICLASS,
    TUTOR_VIP_4SKILL,
    TUTOR_VIP_GIAOTIEP,
    TUTOR_VIP_NGUPHAP,
    AICLASS_SPEAK,
    AICLASS_PRACTICE,
    EDUPIA_CLUB
};

const TYPE_CATEGORY = "category";
const TYPE_COMBO = "category_combo";

const TYPE_OPTIONS = {
    [TYPE_CATEGORY]: translate('categories.type.product'),
    [TYPE_COMBO]: translate('categories.type.product_combo')
};

const DISPLAY_CODE_PDF = {
    SHOW: 1,
    HIDE: 2
};

const DISPLAY_CODE_PDF_OPTIONS = {
    [DISPLAY_CODE_PDF.SHOW]: translate('categories.display_code_pdf_option.show_pdf'),
    [DISPLAY_CODE_PDF.HIDE]: translate('categories.display_code_pdf_option.not_show_pdf')
};



export default {
    DISPLAY_CODE_PDF,
    TYPE_CATEGORY,
    TYPE_COMBO,
    PRODUCT_GROUP,
    TYPE_OPTIONS,
    DISPLAY_CODE_PDF_OPTIONS
};
