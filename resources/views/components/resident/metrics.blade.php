<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-ui.stat-card
        label="Active Bookings"
        value="0"
        trend="No pending reservations"
        trendType="positive"
        icon="calendar"
        iconVariant="primary"
    />

    <x-ui.stat-card
        label="Active Gate Passes"
        value="0"
        trend="All visitors cleared"
        trendType="positive"
        icon="shield-check"
        iconVariant="secondary"
    />

    <x-ui.stat-card
        label="Registered Vehicles"
        value="0"
        trend="RFID / Decal active"
        trendType="positive"
        icon="car"
        iconVariant="warning"
    />

    <x-ui.stat-card
        label="Registered Pets"
        value="0"
        trend="Vaccinations updated"
        trendType="positive"
        icon="dog"
        iconVariant="success"
    />
</div>
