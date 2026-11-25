document.addEventListener('DOMContentLoaded', function() {
    // Pencarian mobil berdasarkan kata kunci.
    const input = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearSearch');
    
    if (input && clearBtn) {
        function toggleClear() {
            clearBtn.classList.toggle('d-none', input.value.length === 0);
        }
        toggleClear();
        input.addEventListener('input', toggleClear);
        clearBtn.addEventListener('click', function() {
            input.value = '';
            toggleClear();
            input.closest('form').submit();
        });
    }

    // Penyaring katalog di panel samping.
    const filterForm = document.getElementById('filterForm');
    const filterInputs = document.querySelectorAll('.filter-checkbox, .filter-radio, .filter-input');
    
    if (filterForm && filterInputs.length > 0) {
        let timeout = null;
        
        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                // Tunggu pengguna selesai mengetik angka sebelum memperbarui hasil.
                if(this.type === 'number') {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        filterForm.submit();
                    }, 800);
                } else {
                    filterForm.submit();
                }
            });
        });
    }
});
