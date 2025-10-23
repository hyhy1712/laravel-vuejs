<template>
    <div ref="pdfContent" class="pdf-content">
        <div class="page" v-for="(item, index) in dataPdf" :key="index">
            <div class="content-1">
                <div>
                    {{ $t('order.pdf.customer') }}: <b>{{ item.customer_name }}</b> &nbsp;
                    {{ $t('order.pdf.phone') }}: <b>{{ item.phone }}</b>
                </div>
                <div style="margin-top: 9px;">
                    {{ $t('order.pdf.address_receive') }}:
                    <b>{{ item.address }}</b><b>, {{ item.district_name }}, {{ item.province_name }}</b>
                </div>
                <div style="margin-top: 9px;">
                    {{ $t('order.pdf.package') }}: <b>{{ item.package_name }}</b>
                </div>
                <div style="margin-top: 9px;">
                    {{ $t('order.pdf.total_payment') }}: <b>{{ formatCurrency(item.total_payment) }}</b>
                </div>
                <div style="margin-top: 9px;" v-if="item.posms">
                    {{ $t('order.pdf.gift') }}: <b v-html="item.posms"></b>
                </div>
                <div style="margin-top: 9px;">
                    {{ $t('order.pdf.ship_code') }}: <span>{{ item.ship_code }}</span>
                </div>
            </div>
            <div class="content-2">
                <div style="display: flex; justify-content: space-between;">
                    <div><span>{{ $t('order.pdf.activation_code') }}</span></div>
                    <div style="width: 50%; text-align: center;">
                        <b style="font-size: 14px;">{{ item.code }}</b>
                        <div style="margin-top: 12px; font-size: 7px; font-style: italic;">
                            ({{ $t('order.pdf.scratch_instruction') }})
                        </div>
                    </div>
                </div>
                <div style="margin-top: 9px; text-align: center">
                    {{ $t('order.pdf.serial') }}: <b>{{ item.serial }}</b>
                </div>
                <div style="margin-top: 8px; display: flex; justify-content: space-between;">
                    <div>{{ $t('order.pdf.product') }}: <b>{{ item.product }}</b></div>
                    <div  v-if="item.no" >{{ $t('order.pdf.no') }}: <b>{{ item.no }}</b></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref} from 'vue'
import {formatCurrency} from "@/helpers/commonHelper.js";

const props = defineProps({
    dataPdf: { type: Array, required: true }
})

const pdfContent = ref(null)

defineExpose({ pdfContent })
</script>

<style scoped>
.pdf-content {
    font-family: Arial, sans-serif;
    width: 210mm;
    box-sizing: border-box;
    font-size: 11px;
}

.page {
    width: 210mm;
    box-sizing: border-box;
    padding: 14mm 14mm 14mm 10mm;
    page-break-after: always;
    display: flex;
    justify-content: space-between;
    overflow: hidden;
    margin-top: 13%;
}

.page:last-child {
    page-break-after: auto;
}

.content-1 {
    width: 45%;
    box-sizing: border-box;
}

.content-2 {
    width: 44%;
    box-sizing: border-box;
}
</style>
