<div class="d-grid grid-2 gap-8 mb-8">
    <!-- Purpose & Explanation -->
    <div class="card p-6">
        <div class="d-flex items-center gap-3 mb-3">
            <div class="brand-logo-icon" style="width: 36px; height: 36px;">
                <x-ui.icon name="shield-check" :size="20" />
            </div>
            <h3 class="card-title m-0">Purpose of the Digital Gate Pass System</h3>
        </div>
        <p class="text-sm text-muted mb-4">
            The Barangay Bagong Nayon 1 Digital Gate Pass system was instituted to protect community peace, prevent unauthorized solicitors, expedite visitor entry queues during peak hours, and keep an immutable digital audit log of all non-resident entries.
        </p>

        <h4 class="font-bold text-sm mb-2 text-primary">Visitor Identification Requirements:</h4>
        <ul class="styled-checklist text-xs mb-0">
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>Valid Government ID:</strong> Driver's License, PhilID, Passport, UMID, or Postal ID presented upon arrival.</div>
            </li>
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>Host Resident Confirmation:</strong> Security guards will cross-reference the registered household before entry.</div>
            </li>
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>Vehicle Registration:</strong> Plate number and vehicle model must correspond with the generated pass details.</div>
            </li>
        </ul>
    </div>

    <!-- Village Traffic & Security Rules -->
    <div class="card p-6">
        <div class="d-flex items-center gap-3 mb-3">
            <div class="brand-logo-icon" style="width: 36px; height: 36px;">
                <x-ui.icon name="alert-triangle" :size="20" />
            </div>
            <h3 class="card-title m-0">Village Traffic &amp; Security Regulations</h3>
        </div>
        <ul class="styled-checklist text-xs mb-0">
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>Strict Speed Limit:</strong> Maximum speed of <strong>20 km/h</strong> along all village streets and intersections. Pedestrians and children have absolute right of way.</div>
            </li>
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>No Blowing of Horns:</strong> Honking is strictly prohibited inside residential blocks except in true emergencies.</div>
            </li>
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>Parking Regulations:</strong> Visitors must park parallel only in designated visitor slots or within host driveways. Blocking neighbor driveways or fire hydrants results in immediate towing and fines.</div>
            </li>
            <li>
                <x-ui.icon name="check" :size="16" class="text-secondary" />
                <div><strong>Delivery &amp; Contractor Windows:</strong> Heavy delivery trucks and construction contractors are permitted entry only between <strong>8:00 AM and 5:00 PM</strong>, Monday through Saturday.</div>
            </li>
        </ul>
    </div>
</div>
