import * as yup from 'yup';
import BaseRequest from "@/requests/baseRequest.js";
import {translate} from "@/helpers/commonHelper.js";

const pathTranslate = 'delivery_note.columns.';

const deliveryNoteSchema = yup.object().shape({
    name: yup.string()
        .required(translate(pathTranslate+'name'))
        .max(200, translate(pathTranslate+'name')),
    phone: yup.string()
        .required(translate(pathTranslate+'phone'))
        .matches(/^0[0-9]{9}$/, translate(pathTranslate+'phone')),
    address: yup.string()
        .required(translate(pathTranslate+'address'))
        .max(200, translate(pathTranslate+'address')),
    status: yup.number()
        .required(translate(pathTranslate+'status'))
        .integer(translate(pathTranslate+'status')),
    payment_method: yup.number()
        .required(translate(pathTranslate+'payment_method'))
        .integer(translate(pathTranslate+'payment_method')),
    shipping_carrier: yup.number()
        .required(translate(pathTranslate+'shipping_carrier'))
        .integer(translate(pathTranslate+'shipping_carrier')),
    district_id: yup.number()
        .required(translate('delivery_note.columns.district_id'))
        .typeError(translate('delivery_note.columns.district_id'))
        .integer(translate('delivery_note.columns.district_id')),
    province_id: yup.number()
        .required(translate('delivery_note.columns.province_id'))
        .typeError(translate('delivery_note.columns.province_id'))
        .integer(translate('delivery_note.columns.province_id')),
});

class deliveryNoteRequest extends BaseRequest {
    constructor() {
        super(deliveryNoteSchema);
    }
}

export default deliveryNoteRequest;
