@extends('layouts.dashmaster')

@section('body')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Change Password</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-arrow-left"></i> Back to Profile
                </a>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Change Your Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update-password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password *</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                   id="current_password" name="current_password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter your current password to verify your identity.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password *</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Password must be at least 8 characters long.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation" required>
                            <div class="form-text">Re-enter your new password to confirm.</div>
                        </div>

                        <div class="alert alert-info">
                            <h6><i class="fa fa-info-circle"></i> Password Requirements:</h6>
                            <ul class="mb-0">
                                <li>At least 8 characters long</li>
                                <li>Should be different from your current password</li>
                                <li>Consider using a mix of letters, numbers, and symbols</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-key"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Security Tips</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Use a strong, unique password</li>
                        <li>Don't share your password with anyone</li>
                        <li>Consider using a password manager</li>
                        <li>Change your password regularly</li>
                        <li>Log out when using shared computers</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strength = checkPasswordStrength(password);
        updatePasswordStrengthIndicator(strength);
    });

    function checkPasswordStrength(password) {
        let score = 0;

        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        if (score < 2) return 'weak';
        if (score < 4) return 'medium';
        return 'strong';
    }

    function updatePasswordStrengthIndicator(strength) {
        const input = document.getElementById('password');
        const feedback = input.parentNode.querySelector('.form-text');

        if (feedback) {
            const colors = {
                weak: 'text-danger',
                medium: 'text-warning',
                strong: 'text-success'
            };

            const messages = {
                weak: 'Password strength: Weak',
                medium: 'Password strength: Medium',
                strong: 'Password strength: Strong'
            };

            feedback.className = `form-text ${colors[strength]}`;
            feedback.textContent = messages[strength];
        }
    }
</script>
@endpush
