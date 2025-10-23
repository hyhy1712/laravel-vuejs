<template>
    <div class="title mb-5">
        <h2><b>{{ $t('master_data.title') }}</b></h2>
    </div>
    <div class="content">
        <a-row :gutter="[16, 24]">
            <template v-for="(data, index) in masterDataViewConfigConstant" :key="index">
                <a-col :span="24" :sm="8" v-if="hasPermissions(data.permission)">
                    <a-card class="item p-2" :title="data.title" :bordered="true" @click="redirect(data.route)" />
                </a-col>
            </template>
        </a-row>
    </div>
</template>

<script setup>

import masterDataViewConfigConstant from "@/constants/masterDataViewConfigConstant.js";
import { hasPermissions } from "@/helpers/authHelper.js";
import router from "@/router/index.js";

const redirect = (routeName) => {
    router.push({ name: routeName });
}

</script>

<style scoped>
.item {
    transition: background-color 0.3s ease;
    border: 1px solid black !important;
}

.item:hover {
    cursor: pointer;
    background-color: #e0e0e0;
}

:deep(.ant-card .ant-card-head) {
    border-bottom: none;
}
</style>
