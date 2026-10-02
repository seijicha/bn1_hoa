@if (session('success'))
    <x-ui.alert type="success" title="Success">
        {{ session('success') }}
    </x-ui.alert>
@endif

@if (session('error'))
    <x-ui.alert type="danger" title="Error">
        {{ session('error') }}
    </x-ui.alert>
@endif

@if (session('warning'))
    <x-ui.alert type="warning" title="Notice">
        {{ session('warning') }}
    </x-ui.alert>
@endif

@if (session('info') || session('status'))
    <x-ui.alert type="info" title="Information">
        {{ session('info') ?? session('status') }}
    </x-ui.alert>
@endif
