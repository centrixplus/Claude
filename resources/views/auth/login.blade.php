
<!doctype html>
<html lang="en">
<head>
@php
 $centrix=DB::connection('mysql2')->table('centrix_settings')->where('id','1')->first();

    $date1_ts = strtotime(date('Y-m-d'));
    $date2_ts = strtotime($centrix->expiry_date);
    $diff = $date2_ts - $date1_ts;
    $days=round($diff / 86400);
@endphp
<meta charset="utf-8" />
<title>Login - Centrixplus</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta content="Centrixplus - Callcenter CRM System" name="description" />
<meta content="Centrixplus" name="author" />
<link rel="shortcut icon" href="{{asset('/assets')}}/images/favicon.ico">
<link href="{{asset('/assets')}}/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/css/icons.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
<style type="text/css">
    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
        max-width: 1000px;
        width: 100%;
        display: flex;
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-left {
        flex: 1;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .login-left::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        top: -100px;
        right: -100px;
    }

    .login-left::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        bottom: -50px;
        left: -50px;
    }

    .login-left-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .login-left h2 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .login-left p {
        font-size: 16px;
        opacity: 0.9;
        line-height: 1.6;
    }

    .login-icon {
        width: 120px;
        height: 120px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
        backdrop-filter: blur(10px);
    }

    .login-icon i {
        font-size: 60px;
    }

    .login-right {
        flex: 1;
        padding: 60px 50px;
    }

    .logo-container {
        text-align: center;
        margin-bottom: 40px;
    }

    .logo-container img {
        max-height: 50px;
        margin-bottom: 20px;
    }

    .login-title {
        font-size: 28px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 10px;
    }

    .login-subtitle {
        color: #718096;
        margin-bottom: 30px;
        font-size: 15px;
    }

    .expiry-alert {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(245, 87, 108, 0.4); }
        50% { box-shadow: 0 0 0 10px rgba(245, 87, 108, 0); }
    }

    .expiry-alert strong {
        display: block;
        margin-bottom: 5px;
        font-size: 16px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control {
        height: 50px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding: 12px 20px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .input-icon {
        position: relative;
    }

    .input-icon i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #a0aec0;
        font-size: 18px;
    }

    .input-icon input {
        padding-right: 50px;
    }

    .form-check {
        margin-bottom: 25px;
    }

    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }

    .btn-login {
        height: 55px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .expired-container {
        text-align: center;
        padding: 60px 40px;
    }

    .expired-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
    }

    .expired-icon i {
        font-size: 50px;
        color: white;
    }

    .expired-title {
        font-size: 32px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 15px;
    }

    .expired-text {
        font-size: 18px;
        color: #718096;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .login-card {
            flex-direction: column;
            margin: 10px;
        }

        .login-left {
            padding: 40px 30px;
            min-height: 250px;
        }

        .login-left h2 {
            font-size: 24px;
        }

        .login-left p {
            font-size: 14px;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
        }

        .login-icon i {
            font-size: 40px;
        }

        .login-right {
            padding: 40px 30px;
        }

        .login-title {
            font-size: 24px;
        }

        .form-control {
            height: 48px;
        }

        .btn-login {
            height: 50px;
        }
    }

    @media (max-width: 480px) {
        .login-container {
            padding: 10px;
        }

        .login-right {
            padding: 30px 20px;
        }

        .login-left {
            padding: 30px 20px;
        }
    }
</style>
</head>

<body>

<div class="login-container">
    <div class="login-card">
        <div class="login-left">
            <div class="login-left-content">
                <div class="login-icon">
                    <i class="bx bx-shield-quarter"></i>
                </div>
                <h2>Welcome Back!</h2>
                <p>Access your Centrixplus dashboard and manage your callcenter operations efficiently.</p>
            </div>
        </div>

        <div class="login-right">
            @if($centrix->expiry_date > date('Y-m-d'))
                <div class="logo-container">
                    <img src="{{asset('/assets')}}/images/logo-light2.png" alt="Centrixplus Logo">
                    <h3 class="login-title">Sign In</h3>
                    <p class="login-subtitle">Enter your credentials to continue</p>
                </div>

                @if($centrix->show_date <= date('Y-m-d'))
                <div class="expiry-alert">
                    <strong><i class="bx bx-error-circle"></i> License Expiring Soon!</strong>
                    <small>Your CRM license expires on {{date('d M, Y',strtotime($centrix->expiry_date))}} ({{$days}} days remaining)</small>
                </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    {{ csrf_field() }}

                    <div class="form-group">
                        <label for="username" class="form-label">
                            <i class="bx bx-user"></i> Username
                        </label>
                        <div class="input-icon">
                            <input type="text" class="form-control" name="email" value="{{ old('email') }}" placeholder="Enter your username" autofocus>
                            <i class="bx bx-user-circle"></i>
                        </div>
                        @if ($errors->has('email'))
                            <span class="text-danger">
                                <small><strong>{{ $errors->first('email') }}</strong></small>
                            </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="bx bx-lock"></i> Password
                        </label>
                        <div class="input-icon">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
                            <i class="bx bx-lock-alt"></i>
                        </div>
                        @if ($errors->has('password'))
                            <span class="text-danger">
                                <small><strong>{{ $errors->first('password') }}</strong></small>
                            </span>
                        @endif
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember-check" name="remember">
                        <label class="form-check-label" for="remember-check">
                            Remember me for 30 days
                        </label>
                    </div>

                    <button class="btn btn-login waves-effect waves-light" type="submit">
                        <i class="bx bx-log-in-circle me-2"></i>Sign In
                    </button>
                </form>
            @else
                <div class="expired-container">
                    <div class="expired-icon">
                        <i class="bx bx-error"></i>
                    </div>
                    <h3 class="expired-title">License Expired</h3>
                    <p class="expired-text">Your CRM license has expired. Please contact your administrator to renew your license.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="{{asset('/assets')}}/libs/jquery/jquery.min.js"></script>
<script src="{{asset('/assets')}}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('/assets')}}/libs/metismenu/metisMenu.min.js"></script>
<script src="{{asset('/assets')}}/libs/simplebar/simplebar.min.js"></script>
<script src="{{asset('/assets')}}/libs/node-waves/waves.min.js"></script>
<script src="{{asset('/assets')}}/js/app.js"></script>

</body>
</html>
