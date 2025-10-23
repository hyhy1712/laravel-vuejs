import {watch} from 'vue';
import {capitalizeFirstLetter, cloneObject} from "@/helpers/commonHelper.js";

export function useErrorNormalizerWatch(errorsRef, normalizedErrorsRef) {
    watch(
        () => errorsRef.value,
        (newErrors) => {
            normalizedErrorsRef.value = cloneObject(newErrors);

            Object.keys(normalizedErrorsRef.value).forEach((fieldKey) => {
                normalizedErrorsRef.value[fieldKey] = normalizedErrorsRef.value[fieldKey].map(message => {
                    fieldKey = fieldKey.replace(/_/g, ' ');
                    message = message.replace(fieldKey, 'thông tin này').toLowerCase().trim();
                    return capitalizeFirstLetter(message);
                });
            });
        },
        {immediate: true, deep: true}
    );

}

