<script>
import {
    cibApple,
    cibGoogle,
    cilAccountLogout,
    cilBug,
    cilCalculator,
    cilCamera,
    cilChartLine,
    cilChartPie,
    cilChevronBottom,
    cilContrast,
    cilDescription,
    cilDinner,
    cilHome,
    cilImage,
    cilLayers,
    cilList,
    cilLockLocked,
    cilMenu,
    cilMoon,
    cilNotes,
    cilPencil,
    cilPlus,
    cilPuzzle,
    cilSpeedometer,
    cilStar,
    cilSun,
    cilUser,
    cilWalk,
    cilWallet,
    cilWeightlifitng,
} from '@coreui/icons';

const icons = {
    apple: cibApple,
    google: cibGoogle,
    logout: cilAccountLogout,
    bug: cilBug,
    widgets: cilCalculator,
    camera: cilCamera,
    charts: cilChartPie,
    stats: cilChartLine,
    chevronDown: cilChevronBottom,
    contrast: cilContrast,
    meal: cilDinner,
    home: cilHome,
    list: cilList,
    pages: cilLockLocked,
    menu: cilMenu,
    moon: cilMoon,
    notes: cilNotes,
    docs: cilDescription,
    layers: cilLayers,
    plus: cilPlus,
    components: cilPuzzle,
    dashboard: cilSpeedometer,
    star: cilStar,
    forms: cilPencil,
    icons: cilImage,
    sun: cilSun,
    user: cilUser,
    walk: cilWalk,
    expense: cilWallet,
    exercise: cilWeightlifitng,
};
</script>

<script setup>
const props = defineProps({
    name: {
        type: String,
        validator: (name) => Object.hasOwn(icons, name),
        required: true,
    },
    size: {
        type: Number,
        default: 24,
    },
});
</script>

<template>
    <svg
        class="icon"
        :width="size"
        :height="size"
        :viewBox="`0 0 ${icons[props.name][0]}`"
        aria-hidden="true"
        focusable="false"
        v-html="icons[props.name][1]"
    ></svg>
</template>
