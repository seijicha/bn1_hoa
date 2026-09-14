@if (session('success'))
    <div class="alert alert-success flash-alert shadow-sm" role="alert">
        <div class="alert-icon">✓</div>
        <div class="alert-content">
            <div class="alert-title">Success</div>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="$(this).closest('.alert').fadeOut(200);">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger flash-alert shadow-sm" role="alert">
        <div class="alert-icon">✕</div>
        <div class="alert-content">
            <div class="alert-title">Error</div>
            <div>{{ session('error') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="$(this).closest('.alert').fadeOut(200);">&times;</button>
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning flash-alert shadow-sm" role="alert">
        <div class="alert-icon">⚠</div>
        <div class="alert-content">
            <div class="alert-title">Notice</div>
            <div>{{ session('warning') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="$(this).closest('.alert').fadeOut(200);">&times;</button>
    </div>
@endif

@if (session('info') || session('status'))
    <div class="alert alert-info flash-alert shadow-sm" role="alert">
        <div class="alert-icon">ℹ</div>
        <div class="alert-content">
            <div class="alert-title">Information</div>
            <div>{{ session('info') ?? session('status') }}</div>
        </div>
        <button type="button" class="alert-close" onclick="$(this).closest('.alert').fadeOut(200);">&times;</button>
    </div>
@endif
