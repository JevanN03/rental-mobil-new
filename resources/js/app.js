import './bootstrap';

// Tutup pemberitahuan sementara setelah tiga detik. Pemberitahuan permanen dan halaman admin dikecualikan.
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.startsWith('/admin')) {
        return; // Admin menutup pemberitahuan secara manual.
    }

    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            try {
                let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            } catch (e) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 3000);
});
