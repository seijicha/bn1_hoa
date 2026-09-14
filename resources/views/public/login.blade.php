@extends('layouts.guest')

@section('title', 'Resident Portal Login — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="container py-12">
    <div class="auth-wrapper max-w-md mx-auto">
        <div class="card p-8 auth-card">
            <!-- Brand Emblem & Title -->
            <div class="text-center mb-6">
                <div class="brand-logo-icon mx-auto mb-3" style="width: 48px; height: 48px;">
                    <x-ui.icon name="landmark" :size="28" />
                </div>
                <h1 class="auth-title font-bold text-xl m-0">Resident Portal Login</h1>
                <p class="text-xs text-muted mt-1">
                    Barangay Bagong Nayon 1 Homeowners Association
                </p>
            </div>

            <!-- Login Form -->
            <form id="residentLoginForm" action="/resident/dashboard" method="GET">
                <div class="form-group mb-4">
                    <label for="resident_identifier" class="form-label required">Resident ID or Registered Email</label>
                    <div class="input-with-icon">
                        <input type="text" id="resident_identifier" name="identifier" class="form-control" placeholder="e.g. RES-1042 or homeowner@example.com" value="homeowner@bagongnayon1hoa.org" required>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <div class="d-flex justify-between items-center mb-1">
                        <label for="resident_password" class="form-label required m-0">Password</label>
                        <button type="button" class="btn-link text-xs" id="forgotPasswordBtn">
                            Forgot Password?
                        </button>
                    </div>
                    <div class="input-with-icon position-relative">
                        <input type="password" id="resident_password" name="password" class="form-control" placeholder="Enter your password" value="password123" required>
                    </div>
                </div>

                <div class="d-flex justify-between items-center mb-6">
                    <label class="d-flex items-center gap-2 cursor-pointer text-xs text-muted">
                        <input type="checkbox" name="remember" class="form-checkbox" checked>
                        <span>Keep me logged in</span>
                    </label>
                </div>

                <div class="mb-4">
                    <button type="submit" class="btn btn-primary w-full btn-lg" id="submitLoginBtn">
                        Sign In to Resident Portal &rarr;
                    </button>
                </div>
            </form>

            <!-- Registration Guidance Box -->
            <div class="p-4 rounded bg-subtle border text-xs text-muted mt-6">
                <div class="font-bold text-primary mb-1">New Homeowner or Tenant?</div>
                <p class="m-0 mb-2">
                    Resident accounts are pre-authorized upon submission of proof of residency or lease contract. To claim your account, please visit the HOA Secretariat Office or present your HOA RFID receipt.
                </p>
                <a href="{{ route('public.contact') }}" class="text-secondary font-bold underline">Contact Office for Account Registration &rarr;</a>
            </div>

            <div class="text-center mt-6">
                <a href="{{ route('public.landing') }}" class="text-xs text-muted hover-underline">
                    &larr; Return to Public Website Home
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Forgot Password Assistance -->
<div id="forgotPasswordModal" class="modal-backdrop-custom" style="display: none;">
    <div class="modal-dialog-custom" style="max-width: 480px;">
        <div class="modal-header-custom">
            <div class="d-flex items-center gap-2">
                <div class="brand-logo-icon" style="width: 32px; height: 32px;">
                    <x-ui.icon name="key-round" :size="18" />
                </div>
                <h3 class="modal-title-custom m-0">Password Recovery Assistance</h3>
            </div>
            <button type="button" class="modal-close-btn" id="closeForgotModalBtn">
                <x-ui.icon name="x" :size="20" />
            </button>
        </div>
        <div class="modal-body-custom py-6">
            <p class="text-sm text-muted mb-4">
                To protect community record security, password resets are processed using your verified email on file or via in-person authentication with the HOA Administration Office.
            </p>
            <div class="form-group mb-4">
                <label for="reset_email" class="form-label required">Enter Your Registered Email Address</label>
                <input type="email" id="reset_email" class="form-control" placeholder="resident@example.com">
            </div>
            <div class="d-flex justify-end gap-2">
                <button type="button" class="btn btn-primary btn-sm" id="sendResetLinkBtn">
                    Request Password Reset Link
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const forgotBtn = document.getElementById('forgotPasswordBtn');
        const forgotModal = document.getElementById('forgotPasswordModal');
        const closeForgotBtn = document.getElementById('closeForgotModalBtn');
        const sendResetBtn = document.getElementById('sendResetLinkBtn');

        if (forgotBtn && forgotModal) {
            forgotBtn.addEventListener('click', function () {
                forgotModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        }

        function closeForgotModal() {
            if (forgotModal) {
                forgotModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        if (closeForgotBtn) closeForgotBtn.addEventListener('click', closeForgotModal);
        if (sendResetBtn) {
            sendResetBtn.addEventListener('click', function () {
                const email = document.getElementById('reset_email').value.trim();
                if (!email) {
                    alert('Please provide your registered email address.');
                    return;
                }
                alert('A password reset instruction email has been dispatched to ' + email + '.');
                closeForgotModal();
            });
        }

        if (forgotModal) {
            forgotModal.addEventListener('click', function (e) {
                if (e.target === forgotModal) {
                    closeForgotModal();
                }
            });
        }
    });
</script>
@endpush
