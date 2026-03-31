<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background: #fce4ec;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #ec407a, #c2185b);
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 40px;
            text-align: center;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin-bottom: 20px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            display: block;
            padding: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar ul li a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h3 {
            color: #c2185b;
        }

        .logout-btn {
            background: #ec407a;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #ad1457;
        }

        .content {
            padding: 40px;
        }

        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 500px;
        }

        .welcome-card h2 {
            color: #c2185b;
            margin-bottom: 15px;
        }

        .info {
            margin-top: 10px;
            color: #555;
        }

        @media(max-width: 768px){
            .sidebar{
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚 Perpus</h2>
        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Daftar Buku</a></li>
            <li><a href="#">Riwayat Peminjaman</a></li>
            <li><a href="#">Profil Saya</a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- NAVBAR -->
        <div class="navbar">
            <h3>Halo, {{ Auth::user()->name }} 💗</h3>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="logout-btn">Logout</button>
            </form>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <div class="welcome-card">
                <h2>Selamat Datang di Dashboard User 🎀</h2>
                <p class="info"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p class="info"><strong>No Telepon:</strong> {{ Auth::user()->no_telepon }}</p>
                <p class="info"><strong>Status:</strong> Member Aktif</p>
            </div>
        </div>

    </div>

</body>
</html>