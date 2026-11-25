document.addEventListener('DOMContentLoaded', function() {
    // Baca pengaturan formulir dari atribut data pada elemen pembungkus.
    const container = document.getElementById('order-form-container');
    if (!container) return;

    // Tarif mobil untuk menghitung perkiraan biaya sewa.
    const pricePerDay = Number(container.dataset.priceDay || 0);
    const pricePerHour = Number(container.dataset.priceHour || 0);
    const priceWithDriver = Number(container.dataset.priceWithDriver || 0);
    const profileUpdateUrl = container.dataset.profileUpdateUrl || '';
    const csrfToken = container.dataset.csrfToken || '';
    const oldDriverId = container.dataset.oldDriverId || '';

    // Elemen pengaturan penyewaan.
    const serviceLepas = document.getElementById('service_lepas_kunci');
    const serviceSopir = document.getElementById('service_dengan_sopir');
    const serviceCard1 = document.getElementById('serviceCard1');
    const serviceCard2 = document.getElementById('serviceCard2');
    const lepasAlert = document.getElementById('lepasKunciAlert');
    const denganSopirAlert = document.getElementById('denganSopirAlert');
    const sopirFields = document.getElementById('denganSopirFields');

    const rentHarian = document.getElementById('rent_harian');
    const rentJam = document.getElementById('rent_jam');
    const startDate = document.getElementById('start_date');
    const endDateHidden = document.getElementById('end_date');
    const endDateHarian = document.getElementById('end_date_harian');
    const endDateJamHour = document.getElementById('end_date_jam_hour');
    const endDateJamMinute = document.getElementById('end_date_jam_minute');
    const endTimeHint = document.getElementById('end_time_hint');
    const endTimeValue = document.getElementById('end_time_value');
    const durationDisplay = document.getElementById('durationDisplay');

    const identityInput = document.getElementById('identity_doc');
    const identityPreview = document.getElementById('identityPreview');
    const identityPreviewImg = document.getElementById('identityPreviewImg');

    // Elemen ringkasan biaya.
    const summaryCarCost = document.getElementById('summaryCarCost');
    const summaryCarCostLabel = document.getElementById('summaryCarCostLabel');
    const summaryDriverRow = document.getElementById('summaryDriverRow');
    const summaryDriverCost = document.getElementById('summaryDriverCost');
    const summaryBBMNote = document.getElementById('summaryBBMNote');
    const summaryTotal = document.getElementById('summaryTotal');
    const summaryDP = document.getElementById('summaryDP');
    const summaryRemaining = document.getElementById('summaryRemaining');

    // Pilihan waktu selesai menurut satuan sewa.
    function getStartTime() {
        if (!startDate.value) return null;
        const d = new Date(startDate.value);
        const hh = String(d.getHours()).padStart(2, '0');
        const mm = String(d.getMinutes()).padStart(2, '0');
        return `${hh}:${mm}`;
    }

    // Susun tanggal lokal dalam format YYYY-MM-DD.
    function getStartDate() {
        if (!startDate.value) return null;
        const d = new Date(startDate.value);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    function getFormattedStartDate() {
        if (!startDate.value) return null;
        const d = new Date(startDate.value);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${dd}/${mm}/${yyyy}`;
    }

    function syncEndDateHidden() {
        if (!rentHarian || !endDateHidden || !endDateHarian || !startDate) return;
        const isHarian = rentHarian.checked;
        if (isHarian) {
            if (endDateHarian.value && startDate.value) {
                const timeStr = getStartTime();
                endDateHidden.value = endDateHarian.value + 'T' + (timeStr || '00:00');
            } else {
                endDateHidden.value = '';
            }
        } else {
            if (endDateJamHour && endDateJamHour.value && startDate.value) {
                const dateStr = getStartDate();
                const d = new Date(startDate.value);
                const mm = String(d.getMinutes()).padStart(2, '0');
                endDateHidden.value = dateStr + 'T' + endDateJamHour.value + ':' + mm;
            } else {
                endDateHidden.value = '';
            }
        }
    }

    const endDateJamWrapper = document.getElementById('end_date_jam_wrapper');
    const endDateJamHint = document.getElementById('end_date_hint');
    const endDateJamValue = document.getElementById('end_date_value');
    const endDateHarianWrapper = document.getElementById('end_date_harian_wrapper');

    function updateEndDateMode() {
        if (!rentHarian || !rentJam) return;
        const isHarian = rentHarian.checked;
        if (isHarian) {
            if (endDateHarianWrapper) endDateHarianWrapper.style.display = 'flex';
            if (endDateJamWrapper) endDateJamWrapper.style.display = 'none';
            // Tampilkan jam selesai untuk sewa harian.
            if (startDate && startDate.value) {
                const timeStr = getStartTime();
                if (endTimeValue) endTimeValue.textContent = timeStr;
                if (endTimeHint) endTimeHint.style.display = '';
            } else {
                if (endTimeHint) endTimeHint.style.display = 'none';
            }
        } else {
            if (endDateHarianWrapper) endDateHarianWrapper.style.display = 'none';
            if (endDateJamWrapper) endDateJamWrapper.style.display = 'flex';
            // Tampilkan tanggal dan menit selesai untuk sewa per jam.
            if (startDate && startDate.value) {
                const dateStr = getFormattedStartDate();
                if (endDateJamValue) endDateJamValue.textContent = dateStr;
                if (endDateJamHint) endDateJamHint.style.display = '';

                const d = new Date(startDate.value);
                const mm = String(d.getMinutes()).padStart(2, '0');
                if (endDateJamMinute) endDateJamMinute.textContent = mm;
            } else {
                if (endDateJamHint) endDateJamHint.style.display = 'none';
            }
        }
        syncEndDateHidden();
        calculateAll();
    }

    // Selaraskan petunjuk dan waktu selesai setelah waktu mulai berubah.
    if (startDate) {
        startDate.addEventListener('change', function() {
            if (!rentHarian) return;
            const isHarian = rentHarian.checked;
            if (startDate.value) {
                if (isHarian) {
                    const timeStr = getStartTime();
                    if (endTimeValue) endTimeValue.textContent = timeStr;
                    if (endTimeHint) endTimeHint.style.display = '';
                } else {
                    const dateStr = getFormattedStartDate();
                    if (endDateJamValue) endDateJamValue.textContent = dateStr;
                    if (endDateJamHint) endDateJamHint.style.display = '';

                    // Isi menit selesai untuk sewa per jam.
                    const d = new Date(startDate.value);
                    const mm = String(d.getMinutes()).padStart(2, '0');
                    if (endDateJamMinute) endDateJamMinute.textContent = mm;
                }
            }
            syncEndDateHidden();
            calculateAll();
        });
        startDate.addEventListener('input', function() {
            startDate.dispatchEvent(new Event('change'));
        });
    }

    if (endDateHarian) {
        endDateHarian.addEventListener('change', function() {
            syncEndDateHidden();
            calculateAll();
        });
    }
    if (endDateJamHour) {
        endDateJamHour.addEventListener('change', function() {
            syncEndDateHidden();
            calculateAll();
        });
    }
    ['click', 'change'].forEach(evt => {
        if (rentHarian) rentHarian.addEventListener(evt, updateEndDateMode);
        if (rentJam) rentJam.addEventListener(evt, updateEndDateMode);
    });

    // Pulihkan waktu selesai saat penyewa kembali dari halaman pembayaran.
    // Simpan nilai awal sebelum menjalankan updateEndDateMode() karena
    // syncEndDateHidden() akan menulis ulang nilai pada kolom tersembunyi.
    const prefillEndValue = endDateHidden ? endDateHidden.value : '';
    if (prefillEndValue) {
        const prefillEnd = new Date(prefillEndValue);
        if (!isNaN(prefillEnd.getTime())) {
            const isHarian = rentHarian && rentHarian.checked;
            if (isHarian && endDateHarian) {
                const yyyy = prefillEnd.getFullYear();
                const mm = String(prefillEnd.getMonth() + 1).padStart(2, '0');
                const dd = String(prefillEnd.getDate()).padStart(2, '0');
                endDateHarian.value = `${yyyy}-${mm}-${dd}`;
            } else if (endDateJamHour) {
                const hourVal = String(prefillEnd.getHours()).padStart(2, '0');
                endDateJamHour.value = hourVal;
                const hourBtn = document.getElementById('end_date_jam_hour_btn');
                if (hourBtn) hourBtn.textContent = hourVal;
            }
        }
    }

    // Pilihan layanan dengan sopir atau lepas kunci.
    function updateServiceUI() {
        if (!serviceLepas) return;
        const rentJamLabel = document.getElementById('rent_jam_label');
        const sopirRentTypeNote = document.getElementById('sopirRentTypeNote');

        if (serviceLepas.checked) {
            if (lepasAlert) lepasAlert.classList.remove('d-none');
            if (denganSopirAlert) denganSopirAlert.classList.add('d-none');
            if (sopirFields) sopirFields.style.display = 'none';
            if (serviceCard1) serviceCard1.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
            if (serviceCard2) serviceCard2.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
            
            if (rentJam) {
                rentJam.disabled = false;
                rentJam.style.display = '';
            }
            if (rentJamLabel) {
                rentJamLabel.style.display = '';
            }
            if (sopirRentTypeNote) sopirRentTypeNote.classList.add('d-none');
        } else {
            if (lepasAlert) lepasAlert.classList.add('d-none');
            if (denganSopirAlert) denganSopirAlert.classList.remove('d-none');
            if (sopirFields) sopirFields.style.display = '';
            if (serviceCard2) serviceCard2.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
            if (serviceCard1) serviceCard1.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
            
            if (rentHarian) {
                rentHarian.checked = true;
                if (rentJam) rentJam.checked = false;
            }
            if (rentJam) {
                rentJam.disabled = true;
                rentJam.style.display = 'none';
            }
            if (rentJamLabel) {
                rentJamLabel.style.display = 'none';
            }
            if (sopirRentTypeNote) sopirRentTypeNote.classList.remove('d-none');
            
            // Selaraskan waktu selesai setelah satuan sewa berubah menjadi harian.
            updateEndDateMode();
        }
        calculateAll();
    }
    if (serviceLepas) serviceLepas.addEventListener('change', updateServiceUI);
    if (serviceSopir) serviceSopir.addEventListener('change', updateServiceUI);

    // Terapkan pilihan layanan saat formulir dibuka.
    updateEndDateMode();
    updateServiceUI();

    // Perhitungan durasi dan biaya sewa.
    function calculateAll() {
        if (!startDate || !endDateHidden || !startDate.value || !endDateHidden.value) {
            if (durationDisplay) durationDisplay.innerText = '-';
            if (summaryCarCost) summaryCarCost.innerText = 'Rp 0';
            if (summaryDriverCost) summaryDriverCost.innerText = 'Rp 0';
            if (summaryTotal) summaryTotal.innerText = 'Rp 0';
            if (summaryDP) summaryDP.innerText = 'Rp 0';
            if (summaryRemaining) summaryRemaining.innerText = 'Rp 0';
            return;
        }

        const start = new Date(startDate.value);
        const end = new Date(endDateHidden.value);

        if (end <= start) {
            if (durationDisplay) durationDisplay.innerText = 'Waktu tidak valid';
            return;
        }

        const diffMs = end - start;
        let duration, carCost, driverCost = 0;
        const isHarian = rentHarian && rentHarian.checked;
        const isSopir = serviceSopir && serviceSopir.checked;
        const useDriverPrice = isSopir && priceWithDriver > 0;

        if (isHarian) {
            const totalHours = Math.floor(diffMs / (1000 * 60 * 60));
            const totalMinutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
            const baseDays = Math.floor(totalHours / 24);
            const remainderHours = totalHours % 24;
            const remainderMinutes = totalMinutes;

            // Tampilkan durasi dalam hari, jam, dan menit.
            let displayParts = [];
            const displayDays = baseDays > 0 ? baseDays : (remainderHours === 0 && remainderMinutes === 0 ? 1 : 0);
            if (displayDays > 0) displayParts.push(displayDays + ' Hari');
            if (remainderHours > 0) displayParts.push(remainderHours + ' Jam');
            if (remainderMinutes > 0) displayParts.push(remainderMinutes + ' Menit');
            if (displayParts.length === 0) displayParts.push('1 Hari');
            if (durationDisplay) durationDisplay.innerText = displayParts.join(' ');

            // Hitung tarif harian dengan masa sewa minimal satu hari.
            duration = baseDays > 0 ? baseDays : 1;
            carCost = duration * (useDriverPrice ? priceWithDriver : pricePerDay);
        } else {
            // Untuk sewa per jam, tampilkan durasi sebenarnya dan bulatkan durasi tagihan ke atas.
            const totalMinutes = Math.floor(diffMs / (1000 * 60));
            const displayHours = Math.floor(totalMinutes / 60);
            const displayMinutes = totalMinutes % 60;

            let jamParts = [];
            if (displayHours > 0) jamParts.push(displayHours + ' Jam');
            if (displayMinutes > 0) jamParts.push(displayMinutes + ' Menit');
            if (jamParts.length === 0) jamParts.push('1 Jam');
            if (durationDisplay) durationDisplay.innerText = jamParts.join(' ');

            // Bulatkan pecahan jam ke atas untuk menentukan tagihan.
            duration = Math.ceil(totalMinutes / 60);
            if (duration === 0) duration = 1;
            if (useDriverPrice) {
                carCost = duration * Math.round(priceWithDriver / 12);
            } else {
                carCost = duration * (pricePerHour > 0 ? pricePerHour : Math.round(pricePerDay / 12));
            }
        }

        // Biaya sopir dan keterangan pada ringkasan pembayaran.
        if (useDriverPrice) {
            // Tarif price_with_driver sudah mencakup sopir dan BBM.
            if (summaryDriverRow) summaryDriverRow.style.display = 'none';
            if (summaryBBMNote) summaryBBMNote.classList.remove('d-none');
            if (summaryCarCostLabel) summaryCarCostLabel.innerHTML = '<i class="bi bi-car-front me-1"></i> Harga Sewa (Sopir + BBM)';
            driverCost = 0;
        } else if (isSopir) {
            // Gunakan perhitungan terpisah jika tarif dengan sopir belum diisi.
            if (summaryDriverRow) summaryDriverRow.style.display = 'none';
            if (summaryBBMNote) summaryBBMNote.classList.add('d-none');
            if (summaryCarCostLabel) summaryCarCostLabel.innerHTML = '<i class="bi bi-car-front me-1"></i> Harga Sewa Pokok';
            driverCost = 0;
        } else {
            if (summaryDriverRow) summaryDriverRow.style.display = 'none';
            if (summaryBBMNote) summaryBBMNote.classList.add('d-none');
            if (summaryCarCostLabel) summaryCarCostLabel.innerHTML = '<i class="bi bi-car-front me-1"></i> Harga Sewa Pokok';
            driverCost = 0;
        }

        const total = carCost + driverCost;
        const dp = Math.ceil(total * 0.3);
        const remaining = total - dp;

        if (summaryCarCost) summaryCarCost.innerText = 'Rp ' + carCost.toLocaleString('id-ID');
        if (summaryDriverCost) summaryDriverCost.innerText = 'Rp ' + driverCost.toLocaleString('id-ID');
        if (summaryTotal) summaryTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
        if (summaryDP) summaryDP.innerText = 'Rp ' + dp.toLocaleString('id-ID');
        if (summaryRemaining) summaryRemaining.innerText = 'Rp ' + remaining.toLocaleString('id-ID');
    }

    // Pratinjau dokumen identitas.
    if (identityInput) {
        function updateIdentityValidity() {
            const missingDocument = identityInput.required && !identityInput.files?.length;
            identityInput.setCustomValidity(missingDocument
                ? 'Dokumen identitas belum diunggah. Silakan pilih foto dokumen identitas sebelum melanjutkan.'
                : '');
            if (!missingDocument) {
                identityInput.classList.remove('is-invalid');
                identityInput.removeAttribute('aria-invalid');
            }
        }

        updateIdentityValidity();
        identityInput.addEventListener('invalid', function() {
            updateIdentityValidity();
            identityInput.classList.add('is-invalid');
            identityInput.setAttribute('aria-invalid', 'true');
        });
        identityInput.addEventListener('change', function() {
            updateIdentityValidity();
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (identityPreviewImg) identityPreviewImg.src = e.target.result;
                    if (identityPreview) identityPreview.style.display = '';
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                if (identityPreview) identityPreview.style.display = 'none';
            }
        });
    }

    // Penyuntingan data penyewa.
    const btnEdit = document.getElementById('btnEditData');
    const btnBatal = document.getElementById('btnBatalEdit');
    const btnSelesai = document.getElementById('btnSelesaiEdit');
    const editableFields = document.querySelectorAll('.editable-field');
    let originalValues = {};

    if (btnEdit) {
        btnEdit.addEventListener('click', function() {
            // Simpan nilai awal agar perubahan dapat dibatalkan.
            editableFields.forEach(f => { originalValues[f.id] = f.value; });
            // Aktifkan kolom yang dapat diubah.
            editableFields.forEach(f => {
                f.removeAttribute('readonly');
                f.classList.remove('bg-light', 'border-0');
                f.classList.add('bg-white', 'border');
            });
            btnEdit.classList.add('d-none');
            if (btnBatal) btnBatal.classList.remove('d-none');
            if (btnSelesai) btnSelesai.classList.remove('d-none');
        });
    }

    if (btnBatal) {
        btnBatal.addEventListener('click', function() {
            // Pulihkan nilai awal dan kunci kembali kolom.
            editableFields.forEach(f => {
                f.value = originalValues[f.id];
                f.setAttribute('readonly', true);
                f.classList.add('bg-light', 'border-0');
                f.classList.remove('bg-white', 'border');
            });
            if (btnEdit) btnEdit.classList.remove('d-none');
            btnBatal.classList.add('d-none');
            if (btnSelesai) btnSelesai.classList.add('d-none');
        });
    }

    if (btnSelesai) {
        btnSelesai.addEventListener('click', function() {
            // Cegah pengiriman berulang selama data sedang disimpan.
            btnSelesai.disabled = true;
            if (btnBatal) btnBatal.disabled = true;
            btnSelesai.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

            fetch(profileUpdateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: document.getElementById('editName').value,
                    email: document.getElementById('editEmail').value,
                    phone: document.getElementById('editPhone').value,
                    address: document.getElementById('editAddress').value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Kunci kembali kolom setelah penyimpanan.
                    editableFields.forEach(f => {
                        f.setAttribute('readonly', true);
                        f.classList.add('bg-light', 'border-0');
                        f.classList.remove('bg-white', 'border');
                    });
                    if (btnEdit) btnEdit.classList.remove('d-none');
                    if (btnBatal) btnBatal.classList.add('d-none');
                    btnSelesai.classList.add('d-none');

                    // Tampilkan konfirmasi penyimpanan.
                    showEditAlert('success', data.message);
                } else {
                    showEditAlert('danger', 'Gagal menyimpan data.');
                }
            })
            .catch(err => {
                showEditAlert('danger', 'Terjadi kesalahan. Silakan coba lagi.');
            })
            .finally(() => {
                btnSelesai.disabled = false;
                if (btnBatal) btnBatal.disabled = false;
                btnSelesai.innerHTML = '<i class="bi bi-check-lg me-1"></i> Selesai';
            });
        });
    }

    function showEditAlert(type, message) {
        const existing = document.getElementById('editAlert');
        if (existing) existing.remove();
        const alert = document.createElement('div');
        alert.id = 'editAlert';
        alert.className = 'alert alert-' + type + ' alert-dismissible fade show mt-3 rounded-3';
        alert.innerHTML = '<i class="bi bi-' + (type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill') + ' me-2"></i>' + message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        const firstField = document.querySelector('.editable-field');
        if (firstField) {
            const row = firstField.closest('.row');
            if (row) row.after(alert);
        }

    }

    // Terapkan nilai awal formulir.
    calculateAll();

    // Pemilihan jam melalui menu.
    const hourOptions = document.querySelectorAll('.hour-option');
    const hourBtn = document.getElementById('end_date_jam_hour_btn');
    if (hourOptions.length > 0 && hourBtn && endDateJamHour) {
        hourOptions.forEach(option => {
            option.addEventListener('click', function(e) {
                e.preventDefault();
                const val = this.getAttribute('data-value');
                endDateJamHour.value = val;
                hourBtn.textContent = val;
                
                // Tandai jam yang dipilih.
                hourOptions.forEach(opt => opt.classList.remove('active', 'bg-primary', 'text-white'));
                this.classList.add('active', 'bg-primary', 'text-white');
                
                // Beri tahu komponen lain bahwa pilihan berubah.
                endDateJamHour.dispatchEvent(new Event('change'));
            });
        });

        // Samakan pilihan awal dan teks tombol dengan nilai yang akan dikirim.
        if (endDateJamHour.value) {
            hourBtn.textContent = endDateJamHour.value;
            const activeOpt = document.querySelector(`.hour-option[data-value="${endDateJamHour.value}"]`);
            if (activeOpt) activeOpt.classList.add('active', 'bg-primary', 'text-white');
        }
    }

    // Pemilihan sopir melalui menu.
    const driverOptions = document.querySelectorAll('.driver-option');
    const driverHiddenInput = document.getElementById('hidden_driver_id');

    if (driverOptions.length > 0 && driverHiddenInput) {
        driverOptions.forEach(option => {
            option.addEventListener('click', function(e) {
                e.preventDefault();
                const val = this.getAttribute('data-value');
                const name = this.getAttribute('data-name');
                const phone = this.getAttribute('data-phone');
                const image = this.getAttribute('data-image');

                driverHiddenInput.value = val;
                
                const selectedContainer = document.getElementById('driverDropdownSelected');
                if (selectedContainer) {
                    let imgHtml = '';
                    if (image) {
                        imgHtml = `<img src="${image}" alt="${name}" class="rounded-circle me-3" style="width: 35px; height: 35px; object-fit: cover;" id="driverDropdownSelectedImg">`;
                    } else {
                        imgHtml = `
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;" id="driverDropdownSelectedImgFallback">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        `;
                    }
                    selectedContainer.innerHTML = `
                        ${imgHtml}
                        <div id="driverDropdownSelectedInfo">
                            <span class="d-block fw-bold text-dark fs-6 text-start">${name}</span>
                            <span class="d-block small text-muted text-start" style="font-size: 0.75rem;"><i class="bi bi-telephone-fill me-1"></i>${phone}</span>
                        </div>
                    `;
                }
                
                // Hapus penanda pada pilihan sebelumnya.
                driverOptions.forEach(opt => {
                    opt.classList.remove('bg-primary', 'text-white');
                    const iconBg = opt.querySelector('.rounded-circle');
                    if (iconBg) {
                        if (iconBg.tagName === 'IMG') {
                            iconBg.className = 'rounded-circle';
                        } else {
                            iconBg.className = 'bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center';
                        }
                    }
                    const nameSpan = opt.querySelector('span.fw-bold');
                    if(nameSpan) nameSpan.className = 'd-block fw-bold text-dark';
                    const phoneSpan = opt.querySelector('span.small');
                    if(phoneSpan) phoneSpan.className = 'd-block small text-muted';
                });

                // Tandai sopir yang baru dipilih.
                this.classList.add('bg-primary', 'text-white');
                const activeIconBg = this.querySelector('.rounded-circle');
                if (activeIconBg) {
                    if (activeIconBg.tagName === 'IMG') {
                        activeIconBg.className = 'rounded-circle border border-2 border-white';
                    } else {
                        activeIconBg.className = 'bg-white text-primary rounded-circle d-flex align-items-center justify-content-center';
                    }
                }
                const activeNameSpan = this.querySelector('span.fw-bold');
                if(activeNameSpan) activeNameSpan.className = 'd-block fw-bold text-white';
                const activePhoneSpan = this.querySelector('span.small');
                if(activePhoneSpan) activePhoneSpan.className = 'd-block small text-white-50';
            });
        });

        // Pulihkan pilihan sopir dari nilai yang tersimpan.
        if (oldDriverId) {
            const selectedOpt = document.querySelector(`.driver-option[data-value="${oldDriverId}"]`);
            if (selectedOpt) {
                selectedOpt.dispatchEvent(new Event('click'));
            }
        }
    }

    // Tutup menu saat halaman digulir.
    const driverDropdownBtn = document.getElementById('driverDropdownBtn');
    if (driverDropdownBtn) {
        window.addEventListener('scroll', function() {
            if (driverDropdownBtn.classList.contains('show')) {
                driverDropdownBtn.click();
            }
        }, { passive: true });
    }
});
