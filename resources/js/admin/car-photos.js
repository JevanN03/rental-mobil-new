document.addEventListener('DOMContentLoaded', function() {
    const area = document.getElementById('photo-upload-area');
    const addBtn = document.getElementById('add-photo-btn');
    let photoCount = 1;

    if (addBtn && area) {
        addBtn.addEventListener('click', function() {
            if (photoCount >= 10) {
                alert('Maksimum 10 foto.');
                return;
            }
            photoCount++;
            const entry = document.createElement('div');
            entry.className = 'photo-entry mb-3 p-3 bg-light rounded';
            entry.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <input type="file" class="form-control" name="photos[]" accept="image/jpeg,image/png,image/jpg">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="captions[]" placeholder="Keterangan foto (opsional)">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-photo">&times;</button>
                    </div>
                </div>
            `;
            area.appendChild(entry);
        });

        area.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-photo')) {
                e.target.closest('.photo-entry').remove();
                photoCount--;
            }
        });
    }
});
