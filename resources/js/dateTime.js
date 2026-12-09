function getDateTimePartsInTimeZone(dateTime, timeZone) {
    const formattedParts = new Intl.DateTimeFormat('en-US', {
        timeZone,
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
    }).formatToParts(new Date(dateTime));

    return Object.fromEntries(
        formattedParts
            .filter(({ type }) => type !== 'literal')
            .map(({ type, value }) => [type, value]),
    );
}

export function formatDateTimeLocalInput(dateTime, timeZone) {
    const { year, month, day, hour, minute } = getDateTimePartsInTimeZone(dateTime, timeZone);

    return `${year}-${month}-${day}T${hour}:${minute}`;
}

export function formatTimeInTimeZone(dateTime, timeZone) {
    return new Intl.DateTimeFormat('en-US', {
        timeZone,
        hour: 'numeric',
        minute: '2-digit',
    }).format(new Date(dateTime));
}

export function getElapsedMinutes(startedAt, endedAt) {
    if (!endedAt) {
        return null;
    }

    return Math.floor((new Date(endedAt).getTime() - new Date(startedAt).getTime()) / 60000);
}
