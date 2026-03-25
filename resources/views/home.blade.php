<!DOCTYPE html>
<html>
<head>
    <title>Supervisor Research Portal - Home</title>

    <style>
        /* Base body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        /* Header styling (top blue bar) */
        header {
            background-color: #0056b3;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Header title style */
        header h1 {
            margin: 0;
            font-size: 20px;
        }

        /* Navigation links styling */
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        /* Hover effect for navigation links */
        nav a:hover {
            text-decoration: underline;
        }

        /* Main content area */
        main {
            padding: 30px;
        }

        /* Card container for welcome message */
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: auto;
        }

        /* Red logout button styling */
        button {
            padding: 10px 15px;
            background-color: #d9534f;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        /* Hover effect for logout button */
        button:hover {
            background-color: #c9302c;
        }
    </style>
</head>

<body>

    {{-- Header bar with title and navigation links --}}
    <header>
        <h1>Supervisor Research Portal - BS160201948</h1>
        <nav>
            {{-- Navigation links to register, view list, and logout --}}
            <a href="/register">Register Supervisor</a>
            <a href="/list">Supervisor List</a>
            <a href="{{ route('logout') }}">Logout</a>
        </nav>
    </header>

    {{-- Main dashboard welcome area --}}
    <main>
        <div class="card">
            {{-- Welcome message for logged-in user --}}
            <h2>Welcome, {{ Auth::user()->name }}</h2>
            <p>This is your dashboard. Use the navigation links above to manage supervisors and view the list.</p>
        </div>
    </main>

</body>
</html>
