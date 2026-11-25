document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('review-container');
    if (!container) return;

    const stars = document.querySelectorAll('.star-item');
    const ratingInput = document.getElementById('rating-input');
    const ratingError = document.getElementById('rating-error');
    
    // Sesuaikan jumlah bintang dengan nilai penilaian.
    function updateStars(value) {
        stars.forEach((star, index) => {
            if(value && index < value) {
                star.classList.remove('bi-star');
                star.classList.add('bi-star-fill');
            } else {
                star.classList.remove('bi-star-fill');
                star.classList.add('bi-star');
            }
        });
    }

    if (ratingInput && stars.length > 0) {
        // Tampilkan bintang kosong jika penyewa belum memberi nilai.
        updateStars(ratingInput.value);

        // Tangani klik dan sorotan pada bintang.
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const val = this.getAttribute('data-value');
                ratingInput.value = val;
                updateStars(val);
                // Sembunyikan pesan kesalahan setelah penilaian dipilih.
                if (ratingError) {
                    ratingError.style.display = 'none';
                }
            });

            // Tampilkan pratinjau nilai saat bintang disorot.
            star.addEventListener('mouseenter', function() {
                const val = this.getAttribute('data-value');
                updateStars(val);
            });
        });

        // Pulihkan nilai pilihan saat penunjuk meninggalkan area penilaian.
        const ratingStarsContainer = document.querySelector('.rating-stars');
        if (ratingStarsContainer) {
            ratingStarsContainer.addEventListener('mouseleave', function() {
                updateStars(ratingInput.value);
            });
        }
    }

    // Periksa kelengkapan ulasan sebelum dikirim.
    const form = container.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            let hasError = false;

            // Periksa jumlah bintang.
            if (!ratingInput.value || ratingInput.value === '' || ratingInput.value === '0') {
                if (ratingError) {
                    ratingError.style.display = 'block';
                }
                hasError = true;
            } else {
                if (ratingError) {
                    ratingError.style.display = 'none';
                }
            }

            // Periksa isi ulasan.
            const contentInput = document.getElementById('content');
            if (contentInput) {
                const contentValue = contentInput.value.trim();
                if (!contentValue) {
                    contentInput.classList.add('is-invalid');
                    // Gunakan kembali wadah pesan agar kesalahan tidak ditampilkan berulang.
                    let feedback = contentInput.parentElement.querySelector('.invalid-feedback');
                    if (!feedback) {
                        feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback';
                        contentInput.parentElement.appendChild(feedback);
                    }
                    feedback.textContent = 'Silakan tulis ulasan Anda terlebih dahulu.';
                    hasError = true;
                } else {
                    contentInput.classList.remove('is-invalid');
                }
            }

            if (hasError) {
                e.preventDefault();
            }
        });
    }

    // Hapus penanda kesalahan saat penyewa mulai menulis.
    const contentInput = document.getElementById('content');
    if (contentInput) {
        contentInput.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
    }

    // Tampilkan konfirmasi pengiriman ulasan dari sesi.
    const successMessage = container.dataset.successMessage;
    if (successMessage) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Berhasil!',
                text: successMessage,
                icon: 'success',
                showConfirmButton: true,
                confirmButtonText: 'OK'
            });
        } else {
            // Gunakan pemberitahuan peramban jika SweetAlert tidak tersedia.
            alert(successMessage);
        }
    }
});
