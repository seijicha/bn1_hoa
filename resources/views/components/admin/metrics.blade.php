<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-ui.stat-card
        label="Pending Bookings"
        value="0"
        trend="Needs verification"
        trendType="negative"
        icon="calendar"
        iconVariant="primary"
    />

    <x-ui.stat-card
        label="Today's Visitors"
        value="0"
        trend="Gate entries active"
        trendType="positive"
        icon="shield-check"
        iconVariant="secondary"
    />

    <x-ui.stat-card
        label="Open Incidents"
        value="0"
        trend="Under review"
        trendType="negative"
        icon="alert-triangle"
        iconVariant="warning"
    />

    <x-ui.stat-card
        label="Total Households"
        value="0"
        trend="Active accounts"
        trendType="positive"
        icon="building"
        iconVariant="success"
    />
</div>
