<script setup>
import Icon from './Icon.vue';
import { getElapsedMinutes, formatTimeInTimeZone } from '../dateTime';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    events: { type: Object, required: true },
});

const page = usePage();
const userTimezone = computed(() => page.props.app.userTimezone);
const eventTypes = computed(() => page.props.catalogs.eventTypes);

const eventTypeDescriptions = {
    expense: 'Record a purchase',
    meal: 'Log what you ate',
    walk: 'Track distance and time',
    exercise: 'Save a workout',
};

const groups = computed(() => groupEventsByLocalDay(props.events.data));

function capitalize(value) {
    return value ? value.charAt(0).toUpperCase() + value.slice(1) : '';
}

function formatTimelineEvent(event) {
    const formattedEvent = {
        ...event,
        type: event.event_type,
        localTime: formatTimeInTimeZone(event.started_at, userTimezone.value),
        durationMinutes: getElapsedMinutes(event.started_at, event.ended_at),
    };

    return { ...formattedEvent, summary: summarizeEvent(formattedEvent) };
}

function groupEventsByLocalDay(events) {
    const eventsByLocalDay = new Map();

    for (const event of events) {
        const localDate = event.local_day;
        const eventsForDay = eventsByLocalDay.get(localDate) ?? [];
        eventsForDay.push(formatTimelineEvent(event));
        eventsByLocalDay.set(localDate, eventsForDay);
    }

    return Array.from(eventsByLocalDay, ([date, eventsForDay]) => ({
        date,
        label: eventsForDay[0].day_label,
        events: eventsForDay,
    }));
}

function summarizeEvent(event) {
    const eventData = event.data ?? {};

    if (event.type.slug === 'expense') {
        const formattedAmount = (eventData.amount_cents / 100).toFixed(2);
        return [`Bs ${formattedAmount}`, eventData.category].filter(Boolean).join(' · ');
    }

    if (event.type.slug === 'meal') {
        return [capitalize(eventData.meal), eventData.description].filter(Boolean).join(' · ');
    }

    if (event.type.slug === 'walk') {
        return [
            eventData.distance_km ? `${eventData.distance_km} km` : null,
            event.durationMinutes ? `${event.durationMinutes} min` : null,
            eventData.steps ? `${Number(eventData.steps).toLocaleString()} steps` : null,
        ]
            .filter(Boolean)
            .join(' · ');
    }

    return [
        eventData.kind,
        eventData.intensity ? capitalize(eventData.intensity) : null,
        event.durationMinutes ? `${event.durationMinutes} min` : null,
    ]
        .filter(Boolean)
        .join(' · ');
}
</script>

<template>
    <div
        v-if="groups.length"
        class="timeline"
    >
        <section
            v-for="group in groups"
            :key="group.date"
            class="timeline__day"
        >
            <h2 class="timeline__day-heading">{{ group.label }}</h2>
            <div class="timeline__list card list-group list-group-flush">
                <Link
                    v-for="event in group.events"
                    :key="event.id"
                    :href="`/events/${event.id}/edit`"
                    class="timeline-row list-group-item list-group-item-action"
                >
                    <span
                        class="event-type-icon"
                        :class="`event-type-${event.type.slug}`"
                    >
                        <Icon
                            :name="event.type.slug"
                            :size="24"
                        />
                    </span>
                    <span class="timeline-row__content">
                        <span class="timeline-row__heading">
                            <strong>{{ event.type.name }}</strong>
                            <time
                                class="timeline-row__time"
                                :datetime="event.started_at"
                            >
                                {{ event.localTime }}
                            </time>
                        </span>
                        <span
                            v-if="event.summary"
                            class="timeline-row__summary"
                        >
                            {{ event.summary }}
                        </span>
                        <span
                            v-if="event.notes"
                            class="timeline-row__notes"
                        >
                            {{ event.notes }}
                        </span>
                        <span
                            v-if="event.attachments.length"
                            class="timeline-row__photos photo-preview-grid"
                        >
                            <img
                                v-for="photo in event.attachments"
                                :key="photo.id"
                                :src="`/attachments/${photo.id}`"
                                class="timeline-row__photo event-photo"
                                alt=""
                                loading="lazy"
                            />
                        </span>
                    </span>
                </Link>
            </div>
        </section>

        <div
            v-if="events.next_page_url"
            class="text-center mt-4"
        >
            <Link
                :href="events.next_page_url"
                class="btn btn-outline-primary"
            >
                Load older entries
            </Link>
        </div>
    </div>

    <section
        v-else
        class="timeline-empty card"
        aria-labelledby="empty-title"
    >
        <div class="card-body p-4 p-sm-5">
            <span
                class="timeline-empty-icon"
                aria-hidden="true"
            >
                <Icon
                    name="notes"
                    :size="34"
                />
            </span>
            <h2
                id="empty-title"
                class="h4 mt-3 mb-1"
            >
                Start your timeline
            </h2>
            <p class="text-body-secondary mb-4">
                Choose what happened. Most entries take just a few taps.
            </p>
            <div class="capture-type-grid">
                <Link
                    v-for="eventType in eventTypes"
                    :key="eventType.slug"
                    :href="`/events/create?type=${eventType.slug}`"
                    class="capture-type-button card text-decoration-none"
                >
                    <span
                        class="event-type-icon"
                        :class="`event-type-${eventType.slug}`"
                    >
                        <Icon
                            :name="eventType.slug"
                            :size="28"
                        />
                    </span>
                    <span>
                        <strong class="d-block">{{ eventType.name }}</strong>
                        <small class="capture-type-description">
                            {{ eventTypeDescriptions[eventType.slug] }}
                        </small>
                    </span>
                </Link>
            </div>
        </div>
    </section>
</template>

<style scoped>
.timeline-empty-icon {
    display: inline-flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    width: 3rem;
    height: 3rem;
    color: var(--cui-primary);
    background: var(--cui-primary-bg-subtle);
    border-radius: var(--cui-border-radius-lg);
}

.timeline-empty {
    max-width: 40rem;
    margin: clamp(var(--ll-space-section), 8vh, 5rem) auto var(--ll-space-section);
    text-align: center;
}

.timeline__day + .timeline__day {
    margin-top: var(--ll-space-section);
}

.timeline__day-heading {
    margin: 0 0 0.625rem;
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--cui-secondary-color);
}

.timeline__list {
    overflow: hidden;
}

.timeline-row {
    display: flex;
    gap: var(--ll-space-row);
    min-height: 5.25rem;
    padding: var(--ll-space-4);
    color: var(--cui-body-color);
    text-decoration: none;
}

.timeline-row__content {
    flex: 1;
    min-width: 0;
}

.timeline-row__heading {
    display: flex;
    gap: var(--ll-space-4);
    justify-content: space-between;
}

.timeline-row__time {
    flex: 0 0 auto;
    font-size: 0.875rem;
    color: var(--cui-secondary-color);
}

.timeline-row__summary,
.timeline-row__notes {
    display: block;
    margin-top: 0.2rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.timeline-row__notes {
    font-size: 0.875rem;
    color: var(--cui-secondary-color);
}

.timeline-row__photos {
    margin-top: var(--ll-space-3);
}

.timeline-row__photo {
    width: 3.25rem;
    height: 3.25rem;
    border-radius: var(--cui-border-radius-lg);
}
</style>
