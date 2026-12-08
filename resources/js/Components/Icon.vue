<script>
import {
    cibApple,
    cibGoogle,
    cilBell,
    cilAccountLogout,
    cilBug,
    cilCalculator,
    cilCamera,
    cilChartLine,
    cilChartPie,
    cilChevronBottom,
    cilCommentBubble,
    cilContrast,
    cilCreditCard,
    cilDescription,
    cilDinner,
    cilEnvelopeClosed,
    cilFile,
    cilHome,
    cilImage,
    cilLayers,
    cilList,
    cilLockLocked,
    cilMenu,
    cilMoon,
    cilNotes,
    cilPencil,
    cilSearch,
    cilSettings,
    cilPlus,
    cilPuzzle,
    cilSpeedometer,
    cilStar,
    cilSun,
    cilTask,
    cilUser,
    cilWalk,
    cilWallet,
    cilWeightlifitng,
} from '@coreui/icons';

const icons = {
    apple: cibApple,
    google: cibGoogle,
    bell: cilBell,
    logout: cilAccountLogout,
    bug: cilBug,
    widgets: cilCalculator,
    camera: cilCamera,
    charts: cilChartPie,
    stats: cilChartLine,
    chevronDown: cilChevronBottom,
    contrast: cilContrast,
    meal: cilDinner,
    mail: cilEnvelopeClosed,
    comment: cilCommentBubble,
    home: cilHome,
    list: cilList,
    pages: cilLockLocked,
    lock: cilLockLocked,
    menu: cilMenu,
    moon: cilMoon,
    notes: cilNotes,
    docs: cilDescription,
    layers: cilLayers,
    plus: cilPlus,
    search: cilSearch,
    settings: cilSettings,
    task: cilTask,
    payment: cilCreditCard,
    project: cilFile,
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
