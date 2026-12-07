<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | {{ config('company.short_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-login-body">

    <div class="login-card">

        <div class="admin-brand">

            @include('partials.brand', ['variant' => 'full'])

        </div>

        <h2>Admin Login</h2>

        <p class="login-sub">Sign in to manage the {{ config('company.short_name') }} website</p>

        @if($errors->any())

        <div class="login-error">

            <i class="fas fa-triangle-exclamation"></i> {{ $errors->first() }}

        </div>

        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">

            @csrf

            <div class="form-group">

                <label>Email Address</label>

                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@ebukamgormedtech.com.ng" required autofocus>

            </div>

            <div class="form-group">

                <label>Password</label>

                <div class="password-field">

                    <input type="password" name="password" id="adminPassword" placeholder="••••••••" required>

                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility()" aria-label="Show or hide password">

                        <i class="fas fa-eye" id="passwordEye"></i>

                    </button>

                </div>

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="fas fa-right-to-bracket"></i> Sign In

            </button>

        </form>

    </div>

</div>

<script>

function togglePasswordVisibility(){

    var input = document.getElementById("adminPassword");

    var eye = document.getElementById("passwordEye");

    if (input.type === "password") {

        input.type = "text";

        eye.className = "fas fa-eye-slash";

    } else {

        input.type = "password";

        eye.className = "fas fa-eye";

    }

}

</script>
</body>
</html>
