<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - thrumble.legal</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 13px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            padding: 28px 24px;
        }
        .brand-badge {
            width: 46px;
            height: 46px;
            background: #0f172a;
            color: #60a5fa;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-badge">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ \App\Models\Setting::get('firm_name', 'thrumble.legal') }}</h5>
            <div class="text-muted small">Advocate Practice Management System</div>
        </div>

        @if(session('info'))
            <div class="alert alert-info py-2 px-3 small mb-3">
                {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0" value="{{ old('email', 'advocate@thrumble.legal') }}" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0" value="password" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember" checked>
                    <label class="form-check-label text-secondary small" for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Dashboard
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <div><strong>Default Demo Credentials:</strong></div>
            <code>advocate@thrumble.legal</code> / <code>password</code>
        </div>

        <div class="mt-3 pt-2 border-top text-center text-muted" style="font-size: 11px;">
            <div>Developed by <a href="https://www.attrixtech.com" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-medium text-secondary">Attrix Technologies</a></div>
            <div>Marketing by <a href="https://www.infusionn.in" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-medium text-secondary">Infusionn Pvt. Ltd.</a></div>
        </div>
    </div>
</body>
</html>
