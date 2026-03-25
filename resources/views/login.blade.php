<!DOCTYPE html>
<html>
<head>
    <title>Supervisor Research Portal - Login</title>

    <style>
        /* General body styling */
        body {
            background-image: url('{{ asset("images/uni4.jpg") }}');
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Center container */
        .container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-direction: column;
            position: relative;
        }

        /* Hero banner container */
        .login-hero-overlay {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        /* Hero text card */
        .hero-card {
            background: rgba(255,255,255,0.85);
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
            max-width: 700px;
            text-align: center;
            pointer-events: auto;
        }

        .hero-card h1 {
            margin: 0 0 6px;
            font-size: 26px;
            color: #0056b3 !important;
        }

        .hero-card p {
            margin: 0;
            font-size: 15px;
            color: #0056b3 !important;
        }

        /* Login form card */
        .login-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            width: 350px;
            margin: auto;
            text-align: center;
        }

        /* Heading inside login card */
        .login-card h2 {
            margin-bottom: 20px;
            color: #0056b3 !important;
        }

        /* Input styling */
        input[type="email"], input[type="password"] {
            width: 92%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 12px;
            background-color: #0056b3;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #004494;
        }

        /* Error text */
        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }

        footer {
            margin-top: 15px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }

    </style>
</head>

<body>

    <div class="container">

        <!-- Hero text above login form -->
        <div class="login-hero-overlay">
            <div class="hero-card">
                <h1>Welcome to Research Submission &amp; Evaluation System</h1>
                <p>
                    This portal allows students to submit their research work, supervisors to review and provide feedback, 
                    and administrators to manage users and generate reports. You can track submission statuses, receive notifications, 
                    and ensure smooth communication between students and supervisors — all in one unified system.
                </p>
            </div>
        </div>

        <div class="login-card">

            <h2>Supervisor Portal Login</h2>

            @if($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Login</button>
            </form>

            <footer>
                &copy; {{ date('Y') }} Supervisor Research Portal - BS160201948
            </footer>
        </div>

    </div>

</body>
</html>
