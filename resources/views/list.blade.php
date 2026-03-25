<!DOCTYPE html>
<html>
<head>
    <title>Supervisor List</title>

    <style>
        /* Base body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        /* Header styling for top navigation bar */
        header {
            background-color: #0056b3;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Header title styling */
        header h1 {
            margin: 0;
            font-size: 20px;
        }

        /* Navigation link styles */
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        /* Hover effect for navigation links */
        nav a:hover {
            text-decoration: underline;
        }

        /* Main content area padding */
        main {
            padding: 30px;
        }

        /* Card-style container for the supervisor table */
        .table-card {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        /* Table layout styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        /* Table borders for all cells */
        table, th, td {
            border: 1px solid #ddd;
        }

        /* Table header styling */
        th {
            background-color: #0056b3;
            color: white;
            padding: 12px;
            text-align: left;
        }

        /* Table cell padding */
        td {
            padding: 10px;
        }

        /* Alternate row background color for readability */
        tr:nth-child(even) {
            background-color: #f4f6f8;
        }
    </style>
</head>

<body>

    {{-- Header bar with title and navigation links --}}
    <header>
        <h1>Supervisor Research Portal</h1>
        <nav>
            {{-- Navigation links to other pages --}}
            <a href="/home">Home</a>
            <a href="/register">Register Supervisor</a>
            <a href="{{ route('logout') }}">Logout</a>
        </nav>
    </header>

    {{-- Main content area showing supervisor list --}}
    <main>
        <div class="table-card">
            <h2>Registered Supervisors</h2>

            {{-- Check if supervisors exist --}}
            @if(count($supervisors) > 0)
                {{-- Supervisor data table --}}
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Affiliation</th>
                        <th>Email</th>
                        <th>Expertise</th>
                        <th>Publications</th>
                    </tr>

                    {{-- Loop through each supervisor and display info --}}
                    @foreach($supervisors as $sup)
                        <tr>
                            <td>{{ $sup->id }}</td>
                            <td>{{ $sup->full_name }}</td>
                            <td>{{ $sup->affiliation }}</td>
                            <td>{{ $sup->email }}</td>
                            <td>{{ $sup->expertise }}</td>
                            <td>{{ $sup->publications }}</td>
                        </tr>
                    @endforeach
                </table>
            @else
                {{-- Message if no supervisors found --}}
                <p>No supervisors found.</p>
            @endif
        </div>
    </main>

</body>
</html>
