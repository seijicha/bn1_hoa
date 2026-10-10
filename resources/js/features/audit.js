/**
 * System Audit Trail Module Interactions & Filtering
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

export function initAuditManagement() {
    let auditFilterDebounce;

    function submitAuditFilterForm() {
        const $form = $('#audit-search-filter-form');
        if ($form.length) {
            $form.submit();
        }
    }

    // Auto-submit audit filter form on dropdown select or date range change
    $(document).on('change', '#audit-search-filter-form select, #audit-date-from, #audit-date-to', function() {
        submitAuditFilterForm();
    });

    // Debounced search query submission
    $(document).on('input', '#audit-search-filter-form input[name="q"]', function() {
        clearTimeout(auditFilterDebounce);
        auditFilterDebounce = setTimeout(function() {
            submitAuditFilterForm();
        }, 400);
    });
}
