// public/js/main.js
document.addEventListener('DOMContentLoaded', () => {
    const roomList = document.getElementById('room-list');
    const tipeKamarSelect = document.getElementById('tipeKamar');
    const kdKamarInput = document.getElementById('kdKamar');
    const bookingForm = document.getElementById('bookingForm');

    // Fungsi untuk mengambil data tipe kamar
    const fetchRoomTypes = async () => {
        try {
            const response = await fetch('../api/tipe_kamar.php');
            if (!response.ok) throw new Error('Gagal mengambil data tipe kamar');
            const rooms = await response.json();
            
            // Tampilkan di daftar kamar
            roomList.innerHTML = rooms.map(room => `
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">${room.nama_tipe}</h5>
                            <p class="card-text">${room.deskripsi || 'Tidak ada deskripsi.'}</p>
                            <p class="card-text"><strong>Harga: Rp. ${Number(room.harga).toLocaleString('id-ID')}</strong></p>
                        </div>
                    </div>
                </div>
            `).join('');

            // Isi dropdown pilihan tipe kamar
            tipeKamarSelect.innerHTML = '<option value="">-- Pilih --</option>' +
                rooms.map(room => `<option value="${room.id_tipe}">${room.nama_tipe}</option>`).join('');

        } catch (error) {
            roomList.innerHTML = `<p class="text-danger">${error.message}</p>`;
        }
    };

    // Event listener untuk perubahan pilihan tipe kamar
    tipeKamarSelect.addEventListener('change', async (e) => {
        const selectedTipeId = e.target.value;
        if (!selectedTipeId) {
            kdKamarInput.value = '';
            return;
        }
        // Di sistem nyata, kita cari kamar kosong berdasarkan tipe ini.
        // Untuk contoh ini, kita hardcode satu kamar 'k001' untuk tipe 'VIP'
        // Anda bisa membuat API baru untuk mencari kamar kosong.
        kdKamarInput.value = 'k001'; 
    });

    // Event listener untuk submit form
    bookingForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Generate ID Pelanggan unik (sederhana)
        const idPelanggan = 'p' + Date.now();

        const pelangganData = {
            id_pelanggan: idPelanggan,
            nama: document.getElementById('nama').value,
            alamat: document.getElementById('alamat').value,
            umur: document.getElementById('umur').value,
        };

        const reservasiData = {
            id_pelanggan: idPelanggan,
            kd_kamar: kdKamarInput.value,
            tgl_checkin: document.getElementById('checkin').value,
            tgl_checkout: document.getElementById('checkout').value,
        };

        try {
            // 1. Tambah Pelanggan Baru
            const responsePelanggan = await fetch('../api/pelanggan.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(pelangganData)
            });
            if (!responsePelanggan.ok) throw new Error('Gagal mendaftarkan pelanggan.');
            
            // 2. Buat Reservasi
            const responseReservasi = await fetch('../api/reservasi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(reservasiData)
            });
            if (!responseReservasi.ok) throw new Error('Gagal membuat reservasi.');

            alert('Reservasi Anda berhasil! Kami akan segera menghubungi Anda.');
            bookingForm.reset();

        } catch (error) {
            alert(`Terjadi kesalahan: ${error.message}`);
        }
    });

    fetchRoomTypes();
});