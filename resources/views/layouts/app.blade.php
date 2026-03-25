<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Research Portal</title>

    {{-- Bootstrap & FontAwesome CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Sidebar link styling */
        body {
            background-image: url('{{ asset("images/uni7.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; 
        }
        .sidebar {
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: white !important;
        }
        .sidebar .nav-link:hover {
            color: #ddd !important;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Supervisor Research Portal BS160201948</a>

            {{-- Notification Bell --}}
            @auth
                <li class="nav-item dropdown ms-auto" style="margin-right: 20px;">
                    <a class="nav-link position-relative" href="#" id="notifBell" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell fs-5"></i>
                        <span id="notifCountBadge"
                              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                              style="display: {{ auth()->user()->unreadNotifications->count() > 0 ? 'inline' : 'none' }}">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    </a>

                    <ul id="notifDropdownMenu"
                        class="dropdown-menu dropdown-menu-end p-2 shadow"
                        aria-labelledby="notifBell"
                        style="min-width:320px; max-height: 300px; overflow-y: auto;">
                        <li id="notifLoading" class="dropdown-item text-center small text-muted">Loading...</li>
                    </ul>
                </li>
            @endauth

            {{-- Logout --}}
            <div class="d-flex">
                <a href="{{ url('/logout') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-3 col-lg-2 bg-primary sidebar py-4">
                <ul class="nav flex-column">

                    {{-- Admin Menu --}}
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.supervisors.create') }}"><i class="fas fa-user-plus"></i> Register Supervisor</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.supervisors.index') }}"><i class="fas fa-users"></i> Supervisor List</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.student.create') }}"><i class="fas fa-user-plus"></i> Register Student</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.student.index') }}"><i class="fas fa-users"></i> Manage Students</a></li>
                        <li class="nav-item"><a href="{{ route('admin.reports') }}" class="nav-link">📊 Reports</a></li>

                    {{-- Supervisor Menu --}}
                    @elseif(Auth::user()->role == 'supervisor')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/supervisor/dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('supervisor.students') }}"><i class="fas fa-user-graduate"></i> My Students</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/supervisor/submissions') }}"><i class="fas fa-file-alt"></i> My Submissions</a></li>

                    {{-- Student Menu --}}
                    @elseif(Auth::user()->role == 'student')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/student/dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.submissions.create') }}"><i class="fas fa-file-upload"></i> Submit Research</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.submissions.index') }}"><i class="fas fa-file-alt"></i> My Submissions</a></li>
                    @endif

                </ul>
            </div>

            {{-- Main Content --}}
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Notification Script --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const bell = document.getElementById("notifBell");
            const menu = document.getElementById("notifDropdownMenu");
            const countBadge = document.getElementById("notifCountBadge");

            async function loadNotifications() {
                const res = await fetch("/notifications/latest");
                const data = await res.json();

                menu.innerHTML = "";

                if (!data.length) {
                    menu.innerHTML = '<li class="dropdown-item text-center small text-muted">No new notifications</li>';
                    countBadge.style.display = "none";
                    return;
                }

                countBadge.textContent = data.length;
                countBadge.style.display = "inline";

                data.forEach((notif) => {
                    const li = document.createElement("li");
                    li.className = "dropdown-item d-flex justify-content-between align-items-start small text-dark fw-semibold";
                    li.innerHTML = `
                        <span>
                            <i class="bi bi-bell me-2 text-primary"></i>
                            ${notif.message}
                            <br><small class="text-muted">${notif.time}</small>
                        </span>
                        <button class="btn btn-sm btn-outline-secondary mark-read-btn" data-id="${notif.id}">
                            Mark as read
                        </button>
                    `;
                    menu.appendChild(li);
                });

                document.querySelectorAll(".mark-read-btn").forEach(btn => {
                    btn.addEventListener("click", async function () {
                        const id = this.getAttribute("data-id");
                        const li = this.closest("li");

                        const res = await fetch(`/notifications/${id}/read`, {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                            }
                        });

                        if (res.ok) {
                            li.style.opacity = "0";
                            setTimeout(() => li.remove(), 400);

                            let current = parseInt(countBadge.textContent);
                            countBadge.textContent = current - 1;
                            if (current - 1 <= 0) countBadge.style.display = "none";
                        }
                    });
                });
            }

            bell.addEventListener("click", loadNotifications);
        });
    </script>

</body>
</html>
