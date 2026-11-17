<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kost Harmoni</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F7F5EF;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .auth-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(52, 75, 58, .10);
        }

        .auth-image {
            background: linear-gradient(rgba(39, 61, 44, .55),
                    rgba(39, 61, 44, .55)), url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=1000');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 55px;
            color: white;
        }

        .auth-image h1 {
            font-size: 34px;
            line-height: 1.4;
            margin-bottom: 15px;
        }

        .auth-image p {
            font-size: 14px;
            line-height: 1.8;
            opacity: .9;
        }

        .auth-form {
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            color: #344B3A;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .logo span {
            color: #879B82;
        }

        .auth-form h2 {
            color: #344B3A;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #344B3A;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #E4E8E1;
            border-radius: 10px;
            font-size: 13px;
            outline: none;
            background: #fff;
        }

        .form-control:focus {
            border-color: #879B82;
            box-shadow: 0 0 0 3px rgba(135, 155, 130, .12);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .error {
            color: #dc3545;
            font-size: 11px;
            margin-top: 5px;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            border: none;
            background: #879B82;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #344B3A;
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #777;
        }

        .auth-footer a,
        .forgot-link {
            color: #667F63;
            font-weight: 600;
            text-decoration: none;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .success-message {
            padding: 12px;
            border-radius: 8px;
            background: #e6f3e8;
            color: #286b38;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .general-error {
            padding: 12px;
            border-radius: 8px;
            background: #fdeaea;
            color: #a52c2c;
            font-size: 12px;
            margin-bottom: 18px;
        }

        @media(max-width: 768px) {
            body {
                padding: 12px;
            }

            .auth-container {
                grid-template-columns: 1fr;
            }

            .auth-image {
                min-height: 220px;
                padding: 25px;
            }

            .auth-image h1 {
                font-size: 24px;
            }

            .auth-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">

        <div class="auth-image">
            <h1>@yield('image-title')</h1>
            <p>@yield('image-description')</p>
        </div>

        <div class="auth-form">
            @yield('content')
        </div>

    </div>
</body>

</html>