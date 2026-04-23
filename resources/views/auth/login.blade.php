<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #1a5da0;
        }

        .login-container {
            background: #ffffff;
            padding: 30px;
            width: 320px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .btn {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            background-color: #0d6efd;
            border: none;
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #0b5ed7;
        }

        .account{
            top: 10px;
            position: relative;
            color: #000000;
            text-decoration: none;
            left: 60px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="input-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" >
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" >
            </div>

            <button class="btn" type="submit">Login</button>
           <a class="account" href="{{ route('register') }}">Create an account</a>
        </form>
    </div>

</body>
</html>