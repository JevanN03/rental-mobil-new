function toggleStatusFilter() {
    const typeEl = document.getElementById('report_type');
    const group = document.getElementById('statusFilterGroup');
    const select = document.getElementById('status');

    if (!typeEl || !group || !select) return;

    const type = typeEl.value;
    
    if (type === 'revenue' || type === 'cars' || type === 'drivers' || type === 'car_conditions') {
        group.style.display = 'none';
        // Hapus pilihan status sebelumnya agar tidak ikut terkirim saat penyaring disembunyikan.
        select.value = 'all';
    } else {
        group.style.display = 'block';
        if (type === 'fines') {
            select.innerHTML = `
                <option value="all">Semua</option>
                <option value="paid">Lunas</option>
                <option value="unpaid">Belum Lunas</option>
            `;
        } else {
            select.innerHTML = `
                <option value="all">Semua</option>
                <option value="pending">Menunggu</option>
                <option value="active">Aktif</option>
                <option value="completed">Selesai</option>
                <option value="cancelled">Batal</option>
            `;
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('report_type');
    if (typeSelect) {
        typeSelect.addEventListener('change', toggleStatusFilter);
    }
    toggleStatusFilter();
});
