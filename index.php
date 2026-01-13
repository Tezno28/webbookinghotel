<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Hotel - Temukan Penginapan Impian Anda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary-color: #007bff; --secondary-color: #6c757d; --background-color: #f4f7f6; --text-color: #333; --white-color: #fff; --light-gray: #ddd; --border-radius: 8px; --box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        body { font-family: 'Poppins', sans-serif; margin:0; background-color:var(--background-color); color:var(--text-color); line-height:1.6;}
        .container { max-width:1200px; margin:0 auto; padding:0 20px;}
        .btn { padding:12px 25px; border:none; border-radius:var(--border-radius); cursor:pointer; font-weight:600; transition:background-color 0.3s ease, transform 0.2s ease; text-decoration:none; display:inline-block;}
        .btn-primary { background-color:var(--primary-color); color:var(--white-color); }
        .btn-primary:hover { background-color:#0056b3; transform:translateY(-2px); }
        .btn-secondary { background-color:var(--secondary-color); color:var(--white-color); }
        .btn-secondary:hover { background-color:#5a6268; }
        .btn-search { background-color:#28a745; color:var(--white-color); align-self:flex-end; }
        .btn-search:hover { background-color:#218838; }
        .full-width { width:100%; }
        .header { background-color:var(--white-color); box-shadow:0 2px 5px rgba(0,0,0,0.1); padding:1rem 0; position:sticky; top:0; z-index:100; }
        .header .container { display:flex; justify-content:space-between; align-items:center; }
        .logo { font-size:1.8rem; font-weight:700; color:var(--primary-color); text-decoration:none; }
        .hero { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://png.pngtree.com/background/20210709/original/pngtree-color-travel-tourism-vacation-picture-image_917677.jpg') no-repeat center center/cover; color:var(--white-color); text-align:center; padding:100px 20px; }
        .hero h1 { font-size:3rem; margin-bottom:10px; }
        .hero p { font-size:1.2rem; margin-bottom:40px; }
        .search-form { background-color: rgba(255,255,255,0.95); padding:30px; border-radius:var(--border-radius); color:var(--text-color); display:flex; gap:20px; flex-wrap:wrap; align-items:flex-end; justify-content:center; }
        .search-form .form-group { flex:1; min-width:150px; }
        .search-form label { display:block; margin-bottom:5px; font-weight:600; }
        .search-form input, .search-form select { width:100%; padding:10px; border:1px solid var(--light-gray); border-radius:4px; font-size:1rem; }
        .popular-hotels { padding:60px 20px; }
        .popular-hotels h2 { text-align:center; margin-bottom:40px; font-size:2.2rem; }
        .hotel-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:30px; }
        .hotel-card { background:var(--white-color); border-radius:var(--border-radius); box-shadow:var(--box-shadow); overflow:hidden; transition:transform 0.3s ease, box-shadow 0.3s ease; }
        .hotel-card:hover { transform:translateY(-10px); box-shadow:0 8px 25px rgba(0,0,0,0.15); }
        .hotel-card img { width:100%; height:200px; object-fit:cover; }
        .card-info { padding:20px; }
        .card-info h3 { margin:0 0 10px; }
        .card-info .price { font-size:1.2rem; font-weight:700; color:var(--primary-color); margin:15px 0; }
        .footer { background-color:#333; color:var(--white-color); text-align:center; padding:20px 0; }
        .modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.6); }
        .modal-content { background-color:var(--white-color); margin:10% auto; padding:30px; border-radius:var(--border-radius); width:90%; max-width:450px; position:relative; animation:fadeIn 0.5s; }
        @keyframes fadeIn { from {opacity:0; transform:translateY(-50px);} to {opacity:1; transform:translateY(0);} }
        .close-btn { color:#aaa; position:absolute; top:15px; right:20px; font-size:28px; font-weight:bold; cursor:pointer; }
        .close-btn:hover { color:var(--text-color); }
        .form-container h2 { text-align:center; margin-bottom:25px; }
        .form-container .form-group { margin-bottom:20px; }
        .form-container label { display:block; margin-bottom:8px; font-weight:600; }
        .form-container input { width:100%; padding:12px; border:1px solid var(--light-gray); border-radius:4px; box-sizing:border-box; }
        .form-container p { text-align:center; margin-top:20px; }
        .form-container a { color:var(--primary-color); text-decoration:none; font-weight:600; }
        .form-container a:hover { text-decoration:underline; }
    </style>
</head>
<body>

    <header class="header">
        <div class="container">
            <a href="login.html" class="logo">HotelKu</a>
            <nav class="nav">
                <button id="loginBtn" class="btn btn-primary">Masuk / Daftar</button>
                <button id="logoutBtn" class="btn" style="display:none;">Keluar</button>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h1>Temukan Hotel Impian Anda</h1>
                <p>Penawaran terbaik untuk liburan yang tak terlupakan</p>

                <form id="searchForm" class="search-form">
                    <div class="form-group">
                        <label for="destination">Destinasi</label>
                        <input type="text" id="destination" placeholder="Kota atau nama hotel" required>
                    </div>
                    <div class="form-group">
                        <label for="checkin">Check-in</label>
                        <input type="date" id="checkin" required>
                    </div>
                    <div class="form-group">
                        <label for="checkout">Check-out</label>
                        <input type="date" id="checkout" required>
                    </div>
                    <div class="form-group">
                        <label for="guests">Tamu</label>
                        <select id="guests">
                            <option value="1">1 Tamu</option>
                            <option value="2">2 Tamu</option>
                            <option value="3">3 Tamu</option>
                            <option value="4">4 Tamu</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-search">Cari Hotel</button>
                </form>
            </div>
        </section>

        <section class="popular-hotels">
            <div class="container">
                <h2>Hotel Populer</h2>
                <div class="hotel-grid">
                    <!-- Dynamic content will be inserted here -->
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 HotelKu. Semua hak dilindungi.</p>
        </div>
    </footer>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>

            <div id="loginForm" class="form-container">
                <h2>Masuk ke Akun Anda</h2>
                <form>
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="email" id="login-email" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary full-width">Masuk</button>
                </form>
                <p>Belum punya akun? <a href="#" id="showRegister">Daftar di sini</a></p>
            </div>

            <div id="registerForm" class="form-container" style="display:none;">
                <h2>Buat Akun Baru</h2>
                <form>
                    <div class="form-group">
                        <label for="register-name">Nama Lengkap</label>
                        <input type="text" id="register-name" required>
                    </div>
                    <div class="form-group">
                        <label for="register-email">Email</label>
                        <input type="email" id="register-email" required>
                    </div>
                    <div class="form-group">
                        <label for="register-password">Password</label>
                        <input type="password" id="register-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary full-width">Daftar</button>
                </form>
                <p>Sudah punya akun? <a href="#" id="showLogin">Masuk di sini</a></p>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginBtn = document.getElementById('loginBtn');
    const logoutBtn = document.getElementById('logoutBtn');
    const modal = document.getElementById('loginModal');
    const closeBtn = document.querySelector('.close-btn');
    const loginFormContainer = document.getElementById('loginForm');
    const registerFormContainer = document.getElementById('registerForm');
    const showRegisterLink = document.getElementById('showRegister');
    const showLoginLink = document.getElementById('showLogin');
    const searchForm = document.getElementById('searchForm');

    loginBtn.addEventListener('click', () => modal.style.display = 'block');
    closeBtn.addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('click', (event) => { if (event.target == modal) modal.style.display = 'none'; });

    showRegisterLink.addEventListener('click', (e) => { e.preventDefault(); loginFormContainer.style.display = 'none'; registerFormContainer.style.display = 'block'; });
    showLoginLink.addEventListener('click', (e) => { e.preventDefault(); registerFormContainer.style.display = 'none'; loginFormContainer.style.display = 'block'; });

    async function loadHotels() {
        try {
            let res = await fetch('api/get_hotels.php', { credentials: 'include' });
            let data = await res.json();
            const grid = document.querySelector('.hotel-grid');
            grid.innerHTML = '';
            data.forEach(h => {
                const el = document.createElement('div');
                el.className = 'hotel-card';
                el.innerHTML = `
                    <img src="https://via.placeholder.com/300x200.png?text=${encodeURIComponent(h.nama_tipe || h.tipe || 'Hotel')}" alt="${h.nama_tipe || h.tipe}">
                    <div class="card-info">
                        <h3>${h.nama_tipe || h.tipe || 'Hotel'}</h3>
                        <p>${h.deskripsi ? h.deskripsi : ''}</p>
                        <div class="price"><span>${h.harga ? 'Rp ' + Number(h.harga).toLocaleString() : (h.biaya ? h.biaya : '-')}</span> /malam</div>
                        <button class="btn btn-secondary btn-detail" data-kd="${h.kd_kamar}">Lihat Detail</button>
                        <button class="btn btn-primary btn-book" data-kd="${h.kd_kamar}">Pesan</button>
                    </div>
                `;
                grid.appendChild(el);
            });

            document.querySelectorAll('.btn-book').forEach(b => {
                b.addEventListener('click', async (e) => {
                    const kd = e.currentTarget.dataset.kd;
                    const checkin = document.getElementById('checkin').value;
                    const checkout = document.getElementById('checkout').value;
                    if (!checkin || !checkout) return alert('Isi tanggal check-in dan check-out terlebih dahulu.');
                    try {
                        let r = await fetch('api/reservasi.php', {
                            method: 'POST',
                            credentials: 'include',
                            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                            body: new URLSearchParams({ kd_kamar: kd, checkin, checkout })
                        });
                        let j = await r.json();
                        if (j.status === 'success') {
                            alert('Reservasi berhasil. ID: ' + j.id_reservasi);
                        } else {
                            alert('Gagal: ' + j.message);
                        }
                    } catch (err) {
                        alert('Error: ' + err);
                    }
                });
            });

        } catch (err) {
            console.error(err);
        }
    }
    loadHotels();

    searchForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const destination = document.getElementById('destination').value;
        try {
            let res = await fetch('api/search.php?destination=' + encodeURIComponent(destination), { credentials: 'include' });
            let data = await res.json();
            const grid = document.querySelector('.hotel-grid');
            grid.innerHTML = '';
            if (data.length === 0) { grid.innerHTML = '<p>Tidak ditemukan hasil.</p>'; return; }
            data.forEach(h => {
                const el = document.createElement('div');
                el.className = 'hotel-card';
                el.innerHTML = `
                    <img src="https://via.placeholder.com/300x200.png?text=${encodeURIComponent(h.nama_tipe || h.tipe || 'Hotel')}" alt="${h.nama_tipe || h.tipe}">
                    <div class="card-info">
                        <h3>${h.nama_tipe || h.tipe || 'Hotel'}</h3>
                        <p>${h.deskripsi ? h.deskripsi : ''}</p>
                        <div class="price"><span>${h.harga ? 'Rp ' + Number(h.harga).toLocaleString() : (h.biaya ? h.biaya : '-')}</span> /malam</div>
                        <button class="btn btn-secondary btn-detail" data-kd="${h.kd_kamar}">Lihat Detail</button>
                        <button class="btn btn-primary btn-book" data-kd="${h.kd_kamar}">Pesan</button>
                    </div>
                `;
                grid.appendChild(el);
            });
        } catch (err) { console.error(err); }
    });

    const loginForm = loginFormContainer.querySelector('form');
    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = new FormData();
        form.append('email', document.getElementById('login-email').value);
        form.append('password', document.getElementById('login-password').value);
        const res = await fetch('api/login.php', { method: 'POST', body: form, credentials: 'include' });
        const j = await res.json();
        if (j.status === 'success') { alert('Login berhasil. Halo ' + j.name); modal.style.display = 'none'; logoutBtn.style.display='inline-block'; loginBtn.style.display='none'; loadHotels(); }
        else { alert(j.message || 'Login gagal'); }
    });

    const registerForm = registerFormContainer.querySelector('form');
    registerForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = new FormData();
        form.append('name', document.getElementById('register-name').value);
        form.append('email', document.getElementById('register-email').value);
        form.append('password', document.getElementById('register-password').value);
        const res = await fetch('api/register.php', { method: 'POST', body: form, credentials: 'include' });
        const j = await res.json();
        if (j.status === 'success') { alert('Registrasi berhasil. Anda sekarang login.'); modal.style.display = 'none'; logoutBtn.style.display='inline-block'; loginBtn.style.display='none'; loadHotels(); }
        else { alert(j.message || 'Gagal daftar'); }
    });

    logoutBtn.addEventListener('click', async () => {
        await fetch('logout.php', { credentials: 'include' });
        alert('Anda telah logout.');
        logoutBtn.style.display='none';
        loginBtn.style.display='inline-block';
    });

});
</script>

</body>
</html>
