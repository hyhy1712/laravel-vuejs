<template>
    <a-select
        v-model:value="state.value"
        :size="size"
        mode="multiple"
        label-in-value
        placeholder=""
        style="width: 100%"
        :filter-option="false"
        :max-tag-count="maxTagCount"
        :not-found-content="state.fetching ? undefined : null"
        :options="state.data"
        :field-names="fieldName"
        @search="afterFetchData"
        @change="$emit('update:value', handleSelectChange())"
    >
        <template v-if="state.fetching" #notFoundContent>
            <a-spin size="small" />
        </template>
    </a-select>
</template>

<script setup>
import {defineProps, reactive, ref, watch} from "vue"; // Import necessary Vue utilities
import {debounce} from 'lodash-es'; // Import lodash debounce function
import {useLoading} from "@/composables/loading.js"; // Import custom loading composables
import Loading from 'vue-loading-overlay'; // Import component Loading

// Define props for the component
const props = defineProps({
    size: {
        type: String,
        default: 'middle', // fallback nếu không truyền
        validator: val => ['small', 'middle', 'large'].includes(val),
    },
    value: [String, Number, Array, Object],
    multiple: Boolean,
    fetchOptions: {type: Function, required: true}, // Function to fetch options (required)
    fieldName: {type: Object, default: {label: 'name', value: 'id'}}, // Default field names for options
    maxTagCount: Number // Maximum number of tags to display
});

const options = ref([]); // Reference for options
const state = reactive({
    data: [], // Array to hold fetched data
    value: [], // Array to hold selected values
    fetching: false, // Boolean to track if data is being fetched
});
const params = ref({
    limit: 10, // Limit of results per fetch
    page: 1, // Current page of results
    keyword: '', // Name parameter for filtering options
    id: props.value ?? [] // Array of selected IDs (default to props.value or empty array)
});

const {setLoading, setLoadingComplete} = useLoading(); // Destructure loading state functions from custom composables

// Function to fetch data from API based on input value
const fetchData = async (value) => {
    setLoading(true); // Set loading state to true
    params.value.keyword = value; // Update name parameter in params object
    // If there is a name or selected IDs, proceed to fetch options
    if (params.value.keyword || params.value.id.length) {
        try {
            state.fetching = true;
            const data = await props.fetchOptions(params.value); // Fetch options data using fetchOptions function
            state.data = [...state.value];
            state.data = removeDuplicates([...state.data, ...data]); // Update data array with fetched options

        } finally {
            state.fetching = false; // Set fetching state to false
            setLoadingComplete(); // Complete loading state
        }
    }
}

const afterFetchData = debounce(fetchData, 1500); // Debounce fetchData function to limit API requests

// Function to get value when selected IDs are present
const getValue = async () => {
    const ids = Array.isArray(params.value.id) ? params.value.id : [];

    if (ids.length && state.fetching) {
        await fetchData('');
        state.value = ids.map(id => ({
            value: id,
            label: state.data.find(item => item.id == id)?.name || id,
        }));
    }

    if (!Array.isArray(props.value) || props.value.length === 0) {
        state.value = [];
    }
};
const removeDuplicates = (array) => {
    const seenIds = new Set();
    return array.filter(item => {
        if (seenIds.has(item.id)) {
            return false;
        } else {
            seenIds.add(item.id);
            return true;
        }
    });
}
const handleSelectChange = () => state.value.map(item => item.value); // Function to handle change in selected values

watch(() => props.value,
    () => {
        getValue()
    },
    {immediate: true}
)
watch(
    () => state.value,
    () => {
        state.data = [];
        state.fetching = false;
    }
);
</script>
