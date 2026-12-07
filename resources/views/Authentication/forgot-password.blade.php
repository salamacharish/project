
<!DOCTYPE html>
<html lang="en">
@include('partials.header')
<title>Forgot Password</title>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <h1>Forgot Password</h1>
            </div>

            <div class="card-body">
                <p>Enter your email address to reset your password.</p>

                <form action="#" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Email address"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        Reset Password
                    </button>
                </form>

                <p class="mt-3">
                    <a href="{{ route('login') }}">Back to Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
