<template>
    <base-select
        :select-type="selectType"
        :fetch-options="fetchOptions"
        :fieldName="fieldName"
        @update:value="$emit('update:value', $event)"
    ></base-select>
</template>

<script setup>
import BaseSelect from "@/components/inputs/selects/BaseSelect.vue";
import {useRoute} from "vue-router";
import {defineProps} from "vue";
import GroupService from "@/services/groupService.js";

const props = defineProps({
    fieldName: {
        type: Object,
        default: () => ({label: "name", value: "id"}),
    },
    excludeGroupId: {
        type: [Number, String],
        default: null,
    },
    selectType: {
        type: String,
        default: "normal",
    },
});

const route = useRoute();
const excludeGroupId = props.excludeGroupId || route.params.id || null;

// Đệ quy tìm tất cả con cháu của excludeGroupId
function getDescendantIds(data, excludeId) {
    const map = new Map();

    // Tạo map với parent_id → danh sách con
    for (const item of data) {
        if (!map.has(item.parent_id)) {
            map.set(item.parent_id, []);
        }
        map.get(item.parent_id).push(item);
    }

    const descendants = new Set();

    function dfs(id) {
        descendants.add(id);
        const children = map.get(id) || [];
        for (const child of children) {
            dfs(child.id);
        }
    }

    dfs(excludeId);
    return descendants;
}

async function fetchOptions(params = {}) {
    try {
        const response = await new GroupService().getOptions({
            excludeParentId: excludeGroupId
        });
        var data = response || [];

        if (excludeGroupId) {
            const excludeIds = getDescendantIds(data, Number(excludeGroupId));
            data = data.filter(item => !excludeIds.has(item.id));
        }
        return data;
    } catch (error) {
        console.error("Lỗi fetchOptions:", error);
        return [];
    }
}

</script>
