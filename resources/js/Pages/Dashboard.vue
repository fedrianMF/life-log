<script setup>
import ActivityOverview from '../Components/Dashboard/ActivityOverview.vue';
import RecentEntriesTable from '../Components/Dashboard/RecentEntriesTable.vue';
import StatWidget from '../Components/Dashboard/StatWidget.vue';
import SummaryCard from '../Components/Dashboard/SummaryCard.vue';
import WeeklyProgress from '../Components/Dashboard/WeeklyProgress.vue';
import AppHeaderBreadcrumb from '../Components/Layout/Header/AppHeaderBreadcrumb.vue';
import AppLayout from '../Layouts/AppLayout.vue';
import { dashboardDemo } from '../demo/dashboard.js';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Teleport to="#app-header-breadcrumb">
        <AppHeaderBreadcrumb :items="[{ label: 'Home' }, { label: 'Dashboard' }]" />
    </Teleport>
    <div class="mb-4">
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-body-secondary mb-0">Demo data for the Life Log overview.</p>
    </div>

    <div class="row g-4 mb-4">
        <div
            v-for="widget in dashboardDemo.widgets"
            :key="widget.label"
            class="col-sm-6 col-xl-3"
        >
            <StatWidget :widget="widget" />
        </div>
    </div>

    <ActivityOverview :activity="dashboardDemo.activity" />

    <div class="row g-4 mb-4">
        <div
            v-for="summary in dashboardDemo.summaries"
            :key="summary.label"
            class="col-md-4"
        >
            <SummaryCard :summary="summary" />
        </div>
    </div>

    <WeeklyProgress :week="dashboardDemo.week" />
    <RecentEntriesTable :entries="dashboardDemo.recentEntries" />
</template>
