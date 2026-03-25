<!DOCTYPE html>
<html>
<head>
    <title>Register Supervisor</title>

    <style>
        /* === Basic Page Layout & Design === */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        /* === Header Styling === */
        header {
            background-color: #0056b3;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 20px;
        }

        /* === Navigation Links === */
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        nav a:hover {
            text-decoration: underline;
        }

        /* === Main Content Area === */
        main {
            padding: 30px;
        }

        /* === Form Card Container === */
        .form-card {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        /* === Headings === */
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* === Form Labels & Inputs === */
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        /* === Buttons === */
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
    </style>
</head>
<body>

    <!-- ===== Header Section ===== -->
    <header>
        <h1>Supervisor Research Portal</h1>
        <nav>
            <a href="/home">Home</a>
            <a href="/list">Supervisor List</a>
            <a href="{{ route('logout') }}">Logout</a>
        </nav>
    </header>

    <!-- ===== Main Section ===== -->
    <main>
        <div class="form-card">
            <h2>Register New Supervisor</h2>

            {{-- === Error Display Block === --}}
            @if($errors->any())
                <div style="color:red; margin-bottom: 10px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- === Success Message === --}}
            @if(session('success'))
                <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:10px; border-radius:5px; margin-bottom:15px;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- === Registration Form === --}}
            <form method="POST" action="/register">
                @csrf  {{-- Laravel CSRF Token for Security --}}
        
                {{-- Full Name --}}
                <label>Full Name:</label>
                <input type="text" name="full_name" required>

                {{-- Affiliation --}}
                <label>Current Affiliation:</label>
                <input type="text" name="affiliation" required>

                {{-- Email --}}
                <label>Email:</label>
                <input type="email" name="email" required>

                {{-- Expertise Checkboxes --}}
                <label>Area of Expertise / Interest:</label><br>
                AI <input type="checkbox" name="expertise[]" value="AI">
                Data Science <input type="checkbox" name="expertise[]" value="Data Science">
                Cybersecurity <input type="checkbox" name="expertise[]" value="Cybersecurity"> 
                IoT <input type="checkbox" name="expertise[]" value="IoT"> 
                Software Engineering <input type="checkbox" name="expertise[]" value="Software Engineering"> 
                <br><br>

                {{-- Hidden Role Field --}}
                <input type="hidden" name="role" value="supervisor">

                {{-- Publications Count --}}
                <label>Number of Publications:</label>
                <input type="number" name="publications" min="1" required>

                {{-- Submit and Reset Buttons --}}
                <button type="submit">Submit</button>
                <br><br>
                <button type="reset">Clear All</button>
            </form>
        </div>
    </main>

</body>
</html>
