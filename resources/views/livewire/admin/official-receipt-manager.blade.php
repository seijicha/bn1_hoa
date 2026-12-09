<div>
    <x-features.receipts.receipt-view
        :receipts="$receipts"
        :metrics="$metrics"
        :categories="$categories"
        :paymentMethods="$paymentMethods"
        :nextOrNumber="$nextOrNumber"
        :residents="$residents"
        :reservations="$reservations"
        :selectedReceipt="$selectedReceipt ?? null"
        :search="$search"
        :category="$category"
        :paymentMethod="$paymentMethod"
        :status="$status"
        :dateFrom="$dateFrom"
        :dateTo="$dateTo"
        :voidReason="$voidReason"
        :form="$form"
    />
</div>

