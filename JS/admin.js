// public/js/admin.js
document.addEventListener('DOMContentLoaded', () => {
    const reservasiTableBody = document.getElementById('reservasi-tbody');

    const fetchReservasi = async () => {
        try {
            const response = await fetch('../api/reservasi.php');
            if (!response.ok) throw new Error('Gagal mengambil data reservasi');
            const reservasi = await response.json();

            reservasiTableBody.innerHTML = reservasi.map(item => `
                <tr>
                    <td>${item.id_reservasi}</td>
                    <td>${item.nama_pelanggan}</td>
                    <td>${item.tipe}</td>
                    <td>${item.tgl_checkin}</td>
                    <td>${item.tgl_checkout}</td>
                    <td><span class="badge bg-${getStatusColor(item.status)}">${item.status}</span></td>
                    <td>
                        ${item.status === 'pending' ? `
                            <button class="btn btn-sm btn-success" onclick="updateStatus(${item.id_reservasi}, 'dibooking')">Konfirmasi</button>
                            <button class="btn btn-sm btn-danger" onclick="updateStatus(${item.id_reservasi}, 'dibatalkan')">Batalkan</button>
                        ` : ''}
                         ${item.status === 'dibooking' ? `
                            <button class="btn btn-sm btn-primary" onclick="updateStatus(${item.id_reservasi}, 'selesai')">Selesai</button>
                        ` : ''}
                    </td>
                </tr>
            `).join('');

        } catch (error) {
            reservasiTableBody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">${error.message}</td></tr>`;
        }
    };

    // Fungsi ini harus diakses globally agar bisa dipanggil dari onclick di HTML
    window.updateStatus = async (id, status) => {
        if (confirm(`Apakah Anda yakin ingin mengubah status menjadi ${status}?`)) {
            try {
                const response = await fetch(`../api/reservasi.php?id=${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `status=${status}`
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message);

                alert(result.message);
                fetchReservasi(); // Refresh data
            } catch (error) {
                alert(`Gagal memperbarui status: ${error.message}`);
            }
        }
    };

    function getStatusColor(status) {
        switch (status) {
            case 'pending': return 'warning';
            case 'dibooking': return 'info';
            case 'selesai': return 'success';
            case 'dibatalkan': return 'danger';
            default: return 'secondary';
        }
    }

    fetchReservasi();
});