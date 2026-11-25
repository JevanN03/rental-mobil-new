<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('[data-condition-form]');
    if (!form) return;

    // Periksa seluruh kategori karena satu foto di baris mana pun memenuhi syarat unggahan.
    form.addEventListener('submit', function (event) {
        let firstMissing = null;
        form.querySelectorAll('[data-photo-category]').forEach(function (group) {
            const inputs = Array.from(group.querySelectorAll('input[type="file"]'));
            inputs.forEach(input => input.setCustomValidity(''));
            const hasPhoto = group.querySelector('.photo-item') || inputs.some(input => input.files.length > 0);
            if (!hasPhoto && inputs.length) {
                inputs[0].setCustomValidity('Foto ' + group.dataset.photoLabel + ' wajib diisi minimal satu foto.');
                firstMissing = firstMissing || inputs[0];
            }
        });
        if (firstMissing) {
            event.preventDefault();
            firstMissing.reportValidity();
        }
    });

    form.addEventListener('change', function (event) {
        const group = event.target.closest('[data-photo-category]');
        if (group) group.querySelectorAll('input[type="file"]').forEach(input => input.setCustomValidity(''));
    });
    form.addEventListener('click', function (event) {
        if (event.target.closest('.btn-add-photo, .btn-remove-row')) {
            form.querySelectorAll('input[type="file"]').forEach(input => input.setCustomValidity(''));
        }
    });
});
</script>
