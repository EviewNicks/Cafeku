<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Layanan Rental</title>
<link rel="stylesheet" href="/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>::after* {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
    box-sizing: border-box;
}

body {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    letter-spacing: 1px;
    background-color: #0c1022;
}

.login_form_container {
    position: relative;
    width: 400px;
    height: 470px;
    max-width: 100%;
    background: #040717;
    border-radius: 50px 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-top: 70px;
}

.login_form_container::before {
    position: absolute;
    width: 170%;
    height: 170%;
    content: '';
    background-image: conic-gradient(transparent, transparent, transparent, #ff0000);
    animation: rotate_border 3s linear infinite;
}

.login_form_container::after {
    position: absolute;
    width: 170%;
    height: 170%;
    content: '';
    background-image: conic-gradient(transparent, transparent, transparent, #00ff2f);
    animation: rotate_border 3s linear infinite;
    animation-delay: -3s;
}

@keyframes rotate_border {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.login_form {
    position: absolute;
    background-color: #0c1022;
    border-radius: 50px 5px;
    inset: 5px;
    padding: 50px 40px;
    z-index: 10;
    color: #00ccff;
}

h2 {
    font-size: 40px;
    font-weight: 600;
    text-align: center;
}

.input_group {
    margin-top: 40px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: start;
}

.input_text {
    width: 95%;
    height: 30px;
    background: transparent;
    border: none;
    outline: none;
    border-bottom: 1px solid #00ccff;
    font-size: 20px;
    padding-left: 10px;
    color: #00ccff;
}

::placeholder {
    font-size: 15px;
    color: #00ccff52;
    letter-spacing: 1px;
}

.fa {
    font-size: 20px;
}

#login_button {
    position: relative;
    width: 300px;
    height: 40px;
    transition: 1s;
    margin-top: 70px;
}

#login_button a {
    position: absolute;
    width: 100%;
    height: 100%;
    text-decoration: none;
    z-index: 10;
    cursor: pointer;
    font-size: 22px;
    letter-spacing: 2px;
    border: 1px solid #00ccff;
    border-radius: 50px;
    background-color: #0c1022;
    display: flex;
    justify-content: center;
    align-items: center;
}

.footer {
    margin-top: 30px;
    display: flex;
    justify-content: space-between;
}

.footer a {
    text-decoration: none;
    cursor: pointer;
    font-size: 18px;
}

.glowIcon {
    text-shadow: 0 0 10px #00ccff;
}

</style>
</head>
<body>
<div class="login_form_container">
    <div class="login_form">
        <h2>Login</h2>
        <div class="input_group">
            <i class="fa fa-user"></i>
            <input type="text" id="username" placeholder="Masukan Username" class="input_text" autocomplete="off">
        </div>
        <div class="input_group">
            <i class="fa fa-unlock-alt"></i>
            <input type="password" id="password" placeholder="Masukan password" class="input_text" autocomplete="off">
        </div>
        <div class="button_group" id="login_button">
            <a id="login" href="{{ route('admin.dashboard') }}">Login</a>
        </div>
        <div class="footer">
            <a href="#">Admin CafeKu</a>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script>
document.getElementById('login').addEventListener('click', function() {
    // Ambil nilai dari input
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    // Validasi sederhana
    if (username === "" || password === "") {
        alert("Username dan password harus diisi!");
        return;
    }

    // Simulasi proses login
    if (username === "admin" && password === "admin12345") {
        alert("Login berhasil!");
        // Redirect ke halaman index.php
        window.location.href = "index.php";
    } else {
        alert("Username atau password salah!");
    }
});
</script>
<script src="js/script.js"></script>
</body>
</html>