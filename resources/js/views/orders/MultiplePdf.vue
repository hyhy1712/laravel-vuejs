<template>
    <div style="display: none;" v-if="hasPermissionShowPdf">
        <BasePdf ref="basePdfRef" :dataPdf="dataPdf" />
    </div>
    <div style="display: flex; flex-direction: column; height: 100vh;">
        <iframe
            v-if="pdfSrc"
            :src="pdfSrc"
            style="flex-grow: 1; width: 100%; border: none;"
        ></iframe>
    </div>
</template>

<script setup>
import {ref, watchEffect} from 'vue'
import {useRoute} from 'vue-router'
import html2pdf from 'html2pdf.js/dist/html2pdf.bundle.min.js'
import OrderService from "@/services/order/orderService.js";
import {hasPermissions} from "@/helpers/authHelper.js";
import PermissionConstant from "@/constants/permissionConstant.js";
import {isEmptyObject, translate} from "@/helpers/commonHelper.js";
import {useLoading} from "@/composables/loading.js";
import BasePdf from './BasePdf.vue'
import {pushRouterWithMessage} from "@/helpers/routeHelper.js";
import {messageError} from "@/helpers/messageHelper.js";
import routeNameConstant from "@/constants/routeNameConstant.js";

const route = useRoute()
const basePdfRef = ref(null)
const pdfSrc = ref('')
const dataPdf = ref([])
const hasPermissionShowPdf = hasPermissions(PermissionConstant.ORDER_SHOW_MULTIPLE_PDF)
const orderService = new OrderService()
const {setLoading, setLoadingComplete} = useLoading()

// Lấy ids từ query dạng mảng
const orderIds = Array.isArray(route.query.ids)
    ? route.query.ids
    : route.query.ids
        ? [route.query.ids]
        : []

const getDetailOrder = () => {

    setLoading()
    console.log('Fetching order details for PDF generation...', orderIds)
    if (!orderIds.length) {
        console.warn('Không có đơn hàng nào được chọn.')
    }else{
        orderService.showMultiplePDF(orderIds).then((data) => {
            if (isEmptyObject(data)) {
                pushRouterWithMessage(messageError, translate('order.pdf.no_data'), routeNameConstant.ORDER_VIEW);
            }
            dataPdf.value = data
            setLoadingComplete()
            previewPdf()
        })
    }

}

const previewPdf = () => {
    html2pdf()
        .set({
            margin: 0,
            image: {type: 'jpeg', quality: 0.98},
            html2canvas: {scale: 2},
            jsPDF: {unit: 'mm', format: 'a4', orientation: 'portrait'}
        })
        .from(basePdfRef.value.pdfContent)
        .toPdf()
        .get('pdf')
        .then((pdf) => {
            const blob = pdf.output('blob')
            pdfSrc.value = URL.createObjectURL(blob)
        })
}

watchEffect(getDetailOrder)
</script>

