@if (session('success'))
    <x-ui.toast type="success" title="Success" :message="session('success')" :duration="4500" />
@endif

@if (session('error'))
    <x-ui.toast type="danger" title="Error" :message="session('error')" :duration="5500" />
@endif

@if (session('warning'))
    <x-ui.toast type="warning" title="Notice" :message="session('warning')" :duration="5000" />
@endif

@if (session('info') || session('status'))
    <x-ui.toast type="info" title="Information" :message="session('info') ?? session('status')" :duration="4500" />
@endif
