<template>
    <Carousel v-bind="settings"
              class="ms-3 mt-3  w-sm-100 w-60">
        <Slide v-for="(item, index) in props.actionCarousel.data" :key="index">
            <a-button type="primary" :class="item.active ? 'app-btn-info': '' " :size="size"
                      @click="() => props.actionCarousel.onAction(item.value)">
                {{ item.name ?? '' }} ({{ item.total ?? '' }})
            </a-button>
        </Slide>
        <template #addons>
            <Navigation/>
        </template>
    </Carousel>
</template>

<script setup>
import {ref, watch} from 'vue'
import {Carousel, Navigation, Slide} from 'vue3-carousel'
import 'vue3-carousel/dist/carousel.css'

// Props
const props = defineProps({
    size: {
        type: String,
        default: 'medium'
    },
    actionCarousel: {
        type: Object,
        default: {}
    }
})

// Carousel settings
const settings = ref({
    itemsToShow: 3,
    wrapAround: false,
})

const breakpoints = ref({
    700: {
        itemsToShow: 4,
    },
    1024: {
        itemsToShow: 4,
    },
    768: {
        itemsToShow: 3,
    },
    563: {
        itemsToShow: 4,
    },
})

watch(() => props.actionCarousel?.data, (newData) => {
});
</script>

<style>
/* ==== Slide chung ==== */
.carousel__slide {
    width: auto !important;
    margin: 0 1% !important;
}

/* Slide đầu tiên và cuối cùng */
.carousel__slide:first-child {
    margin-left: 0 !important;
}

.carousel__slide:last-child {
    margin-right: 0 !important;
}

/* ==== Carousel container ==== */
.carousel {
    width: 70%;
    margin-top: 0 !important;
}

/* ==== Viewport (căn giữa nội dung) ==== */
.carousel__viewport {
    margin-left: auto;
    margin-right: auto;
}

/* ==== Điều hướng: nút prev / next ==== */
.carousel__prev,
.carousel__next {
    box-sizing: content-box;
    background: transparent;
    border-radius: 5px;
    width: 10%;
    height: 100%;
    top: 31%;
}

.carousel__prev {
    left: -7%;
}

.carousel__next {
    right: -7%;
}

/* ==== Icon trong điều hướng ==== */
.carousel__icon {
    width: 100% !important;
    height: 70% !important;
}

/* ==== Hiệu ứng active (nếu dùng) ==== */
.carousel__slide--active .carousel__slide {
    transform: rotateY(20deg) scale(1);
}

/* ==== Responsive - Mobile ==== */
@media (max-width: 575px) {
    .carousel {
        width: 100%;
        margin-top: 100%;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .carousel__viewport {
        width: 95%;
        height: 100%;
        overflow: hidden;
        margin-left: auto;
        margin-right: auto;
    }

    .carousel__prev {
        left: -7%;
    }

    .carousel__next {
        right: -7%;
    }
}

</style>
