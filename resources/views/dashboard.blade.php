
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rumah Makan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff7ed;
        }

        nav {
            background: #9a3412;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            margin: 0;
        }

        .container {
            padding: 40px;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 15px #0001;
        }

        .menu {
            display: flex;
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            flex: 1;
            background: #ffedd5;
            padding: 25px;
            border-radius: 10px;
        }

        .logout button {
            background: white;
            color: #9a3412;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 0;
            width: auto;
        }

        @media (max-width: 650px) {
            .menu {
                flex-direction: column;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <nav>
        <h2>Rumah Makan</h2>

        <form action="/logout" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>

    <div class="container">

        <div class="content">

            <h1>Dashboard Admin</h1>

            <p>
                Selamat datang,
                <strong>{{ session('username') }}</strong>!
            </p>

            <p>
                Anda berhasil masuk ke sistem administrasi rumah makan.
            </p>

            <div class="menu">

                <div class="card">
                    <h3>Data Menu</h3>
                    <p>Kelola daftar makanan dan minuman.</p>
                </div>

                <div class="card">
                    <h3>Data Pesanan</h3>
                    <p>Kelola pesanan pelanggan.</p>
                </div>

                <div class="card">
                    <h3>Data Pelanggan</h3>
                    <p>Kelola informasi pelanggan.</p>
                </div>

            </div>

        </div>

    </div>

</body>
</html>






<!-- 
Pada tugas ini dibuat sistem Login Session menggunakan Middleware
Laravel dengan tema Rumah Makan. Proses dimulai ketika pengguna
membuka website dan diarahkan ke halaman login. Pengguna harus
memasukkan username dan password yang benar agar dapat masuk ke
dashboard. Setelah berhasil login, Laravel menyimpan status login
dan username ke dalam session. Middleware CekLogin bertugas
memeriksa session sebelum pengguna mengakses dashboard. Jika
pengguna belum login, maka akan diarahkan kembali ke halaman login.
Ketika pengguna menekan tombol logout, session akan dihapus sehingga
pengguna harus login kembali untuk mengakses dashboard. -->
