<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafekuu</title>
    <!-- Add Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #000;
            color: #fff;
            overflow-x: hidden;
        }

        /* Background Section */
        .header {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.7)), 
            url('/images/back.jpg') 
            no-repeat center center/cover;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: #fff;
    }


        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            padding: 10px 20px;
            font-size: 14px;
            background: rgba(0, 0, 0, 0.7);
            transition: background 0.3s;
        }

        /* Navbar Styling */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: rgba(0, 0, 0, 0.8);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #e3b873;
            letter-spacing: 2px;
            transition: transform 0.3s;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px; /* Space between icon and text */
        }

        .logo:hover {
            transform: scale(1.1);
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0;
            height: 2px;
            background: #e3b873;
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Book Table Button */
        .book-table {
            padding: 10px 25px;
            background: #e3b873;
            color: #fff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .book-table:hover {
            background: #f0c586;
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            margin-top: auto;
            padding-bottom: 100px;
            color: #fff;
        }

        .hero-section h1 {
            font-size: 56px;
            margin-bottom: 30px;
            animation: fadeIn 1s ease-in-out;
        }

        .hero-section p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            background: transparent;
            border: 2px solid #e3b873;
            color: #fff;
            margin-bottom: 180px;
            text-decoration: none;
            border-radius: 25px;
            font-size: 16px;
            transition: background 0.3s, color 0.3s;
        }

        .btn:hover {
            background: #e3b873;
            color: #000;
        }

        .play-button {
            font-size: 36px;
            color: #e3b873;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .play-button:hover {
            transform: scale(1.2);
        }

        /* Animation for Text */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                padding: 10px 20px;
            }

            .hero-section h1 {
                font-size: 36px;
            }

            .hero-section p {
                font-size: 16px;
            }

            .btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="top-bar">
            <div class="contact-info">
                <span>⏰ Mon-Sat: 24 jam</span>
            </div>
            <div class="logout-button">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="color: #e3b873; background: transparent; border: none; font-size: 16px;">Logout</button>
    </form>
</div>

        </div>
        <nav class="navbar">
            <div class="logo">
                <i class="bi bi-cup-hot"></i>Cafeku
            </div>
            <ul class="nav-links">
                <li><a href="dashboard">Home</a></li>
                <li><a href="{{ route('meja.index')}}">Meja</a></li>
                <li><a href="{{ route('menu.index')}}">Menu</a></li>
                <li><a href="{{ route('pesanan.index')}}">Pesanan</a></li>

            </ul>
            <a href="/reservasi" class="book-table">Reservasi</a>
        </nav>
        <div class="hero-section">
            <h1>Welcome to Cafeku</h1>
            <p>cafeku adalah punya zumar</p>
            <div class="hero-buttons">
                <a href="{{ route('menu.index')}}" class="btn"> Buka MENU</a>
            </div>
            <div class="play-button">
            </div>
        </div>
    </header>
</body>
</html>
