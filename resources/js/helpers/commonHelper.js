import {$t} from "@assets/js/lang/index.js";
import {useErrorNormalizerWatch} from "@/composables/useErrorNormalizerWatch.js";
import { onMounted, onBeforeUnmount } from "vue";
import { bus } from "@/libs/bus.js";

export function isEmptyObject(object) {
    return !object || Object.keys(object).length === 0;
}

export function isObject(value) {
    return (
        typeof value === 'object' &&
        value !== null &&
        !Array.isArray(value)
    );
}

export function isArray(value) {
    return Array.isArray(value);
}

export function buildApiUrl(path) {
    return `/api/${path}`;
}

export function buildApiPathWithParams(path, params) {
    for (const [key, value] of Object.entries(params)) {
        let param = `{${key}}`;
        path = path.replaceAll(param, value);
    }
    return path;
}

export function translate(key) {
    return $t(key);
}

export function isset(value) {
    return typeof value !== 'undefined';
}

export function getEnv(key) {
    return import.meta.env[`VITE_${key}`] ?? null;
}

export function cloneObject(object, type = 'object') {
    let result = {};
    if (type === 'array') {
        result = [];
    }
    return Object.assign(result, object);
}

export function convertConstantToDataSelect(data, hasDefault  = false){
    let result = [];

    if (hasDefault) {
        result.push({
            label: 'None',
            value: null
        });
    }

    data.forEach((value, key) => {
        result.push({
            label: value,
            value: key
        })
    });
    return result;
}

export function convertConstantObjectToDataSelect(data, valueType = "Number") {
    let result = [];

    Object.entries(data).forEach(([key, value]) => {
        let convertedKey;
        switch (valueType) {
            case "Number":
                convertedKey = Number(key);
                break;
            case "String":
                convertedKey = String(key);
                break;
            case "Boolean":
                convertedKey = Boolean(key);
                break;
            // Add more types as needed
            default:
                convertedKey = key; // Default to original key if type is not recognized
        }

        result.push({
            label: value,
            value: convertedKey
        });
    });

    return result;
}

export function createArrayFromObject(data, valueType = "Number"){
    return [
        ...convertConstantObjectToDataSelect(data, valueType)
    ];
}


export function createStyleElement (styleAdded , classQuery){
    // Thêm style tùy chỉnh
    if (styleAdded) {
        const selectProvinceDistrictElement = document.querySelector(classQuery);
        if (selectProvinceDistrictElement) {
            const style = document.createElement('style');
            style.type = 'text/css';
            style.innerHTML = styleAdded;
            selectProvinceDistrictElement.appendChild(style);
        }
    }
}

export function formatToVietnameseCurrency(money){
    const number = parseFloat(money);

    // Check if the conversion was successful
    if (isNaN(number)) {
        throw new Error('Invalid number format');
    }
    const formattedNumber = number.toLocaleString('vi-VN');

    return formattedNumber + ' đ';
}

export function capitalizeFirstLetter(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

export function formatCurrency(value, locales = 'vi-VN') {
    return new Intl.NumberFormat(locales, {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0,
    }).format(value);
}

export function objectToFormData(data) {
    const formData = new FormData();

    Object.entries(data).forEach(([key, value]) => {
        if (value === null || value === undefined) return;

        if (Array.isArray(value)) {
            value.forEach((item, index) => {
                formData.append(`${key}[${index}]`, item);
            });
        } else {
            formData.append(key, value);
        }
    });

    return formData;
}

export function getStorageUrl(path){
    return `/storage/${path}`;
}

export function useBus(event, handler) {
    onMounted(() => bus.on(event, handler));
    onBeforeUnmount(() => bus.off(event, handler));
}
