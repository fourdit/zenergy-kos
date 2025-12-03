/**
 * Zenergy Kos - JavaScript Functions
 * Mengelola interaktivitas aplikasi
 */

// =============================================
// UTILS
// =============================================

/**
 * Format angka ke Rupiah
 */
function formatRupiah(angka) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}

/**
 * Format desimal
 */
function formatDesimal(angka, desimal = 1) {
    return parseFloat(angka).toFixed(desimal);
}

/**
 * Hitung kWh
 */
function hitungKwh(watt, jam) {
    return (watt * jam) / 1000;
}

/**
 * Show/Hide element
 */
function show(element) {
    if (typeof element === 'string') {
        element = document.querySelector(element);
    }
    if (element) {
        element.classList.remove('hidden');
    }
}

function hide(element) {
    if (typeof element === 'string') {
        element = document.querySelector(element);
    }
    if (element) {
        element.classList.add('hidden');
    }
}

// =============================================
// DYNAMIC FORMS
// =============================================

/**
 * Tambah form kamar dinamis
 */
function tambahFormKamar() {
    const container = document.getElementById('kamar-container');
    if (!container) return;
    
    const index = container.children.length;
    
    const formHtml = `
        <div class="card kamar-form" data-index="${index}">
            <div class="card-header flex justify-between items-center">
                <h4>Kamar ${index + 1}</h4>
                <button type="button" class="btn btn-sm btn-danger" onclick="hapusFormKamar(this)">
                    🗑️ Hapus
                </button>
            </div>
            <div class="grid grid-cols-3 gap-md">
                <div class="form-group">
                    <label class="form-label required">Nama Kamar</label>
                    <input type="text" name="kamar_nama[]" class="form-input" placeholder="Kamar A1" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Jatah Maksimal (kWh)</label>
                    <input type="number" name="kamar_jatah[]" class="form-input" placeholder="50" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Penghuni</label>
                    <input type="email" name="kamar_email[]" class="form-input" placeholder="penghuni@email.com">
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', formHtml);
    updateNomorKamar();
}

/**
 * Hapus form kamar
 */
function hapusFormKamar(button) {
    if (confirm('Yakin ingin menghapus kamar ini?')) {
        const kamarForm = button.closest('.kamar-form');
        const kamarId = kamarForm.dataset.kamarId;
        
        // Jika ada ID (existing kamar), tandai untuk dihapus
        if (kamarId) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'kamar_hapus[]';
            input.value = kamarId;
            document.querySelector('form').appendChild(input);
        }
        
        kamarForm.remove();
        updateNomorKamar();
    }
}

/**
 * Update nomor kamar
 */
function updateNomorKamar() {
    const kamarForms = document.querySelectorAll('.kamar-form');
    kamarForms.forEach((form, index) => {
        const heading = form.querySelector('h4');
        if (heading) {
            heading.textContent = `Kamar ${index + 1}`;
        }
    });
}

/**
 * Tambah form alat elektronik
 */
function tambahFormAlat() {
    const container = document.getElementById('alat-container');
    if (!container) return;
    
    const index = container.children.length;
    
    const formHtml = `
        <div class="card alat-form" data-index="${index}">
            <button type="button" class="btn btn-sm btn-danger" onclick="hapusFormAlat(this)" 
                    style="position: absolute; top: 12px; right: 12px;">
                🗑️
            </button>
            <div class="grid grid-cols-2 gap-md">
                <div class="form-group">
                    <label class="form-label required">Nama Alat Elektronik</label>
                    <input type="text" name="alat_nama[]" class="form-input" placeholder="Kulkas Mini" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Jumlah</label>
                    <input type="number" name="alat_jumlah[]" class="form-input" value="1" min="1" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Daya (Watt)</label>
                    <input type="number" name="alat_daya[]" class="form-input" placeholder="500" min="1" required onchange="hitungPreview()">
                </div>
                <div class="form-group">
                    <label class="form-label required">Durasi (Jam/Minggu)</label>
                    <input type="number" name="alat_durasi[]" class="form-input" placeholder="168" min="1" step="0.1" required onchange="hitungPreview()">
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', formHtml);
}

/**
 * Hapus form alat elektronik
 */
function hapusFormAlat(button) {
    const alatForm = button.closest('.alat-form');
    const alatId = alatForm.dataset.alatId;
    
    // Jika ada ID (existing alat), tandai untuk dihapus
    if (alatId) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'alat_hapus[]';
        input.value = alatId;
        document.querySelector('form').appendChild(input);
    }
    
    alatForm.remove();
    hitungPreview();
}

/**
 * Hitung preview real-time (untuk input catatan)
 */
function hitungPreview() {
    const dayaInputs = document.querySelectorAll('input[name="alat_daya[]"]');
    const durasiInputs = document.querySelectorAll('input[name="alat_durasi[]"]');
    
    let totalKwh = 0;
    
    dayaInputs.forEach((input, index) => {
        const daya = parseFloat(input.value) || 0;
        const durasi = parseFloat(durasiInputs[index].value) || 0;
        totalKwh += hitungKwh(daya, durasi);
    });
    
    // Update preview
    const previewKwh = document.getElementById('preview-kwh');
    const previewBiaya = document.getElementById('preview-biaya');
    const hargaPerKwh = parseFloat(document.getElementById('harga-per-kwh')?.value || 1352);
    
    if (previewKwh) {
        previewKwh.textContent = formatDesimal(totalKwh, 2);
    }
    
    if (previewBiaya) {
        previewBiaya.textContent = formatRupiah(totalKwh * hargaPerKwh);
    }
}

// =============================================
// IMAGE UPLOAD PREVIEW
// =============================================

/**
 * Preview gambar sebelum upload
 */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// =============================================
// MODAL
// =============================================

/**
 * Open modal
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

/**
 * Close modal
 */
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }
}

// Close modal saat klik di luar
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        closeModal(e.target.id);
    }
});

// =============================================
// CONFIRMATION
// =============================================

/**
 * Konfirmasi sebelum hapus
 */
function confirmDelete(message = 'Yakin ingin menghapus?') {
    return confirm(message);
}

/**
 * Konfirmasi hapus akun
 */
function confirmHapusAkun() {
    return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus akun?\nSemua data akan hilang dan tidak dapat dikembalikan!');
}

// =============================================
// TABS
// =============================================

/**
 * Switch tab
 */
function switchTab(tabId) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active from all tabs
    document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Show selected tab content
    const selectedContent = document.getElementById(tabId);
    if (selectedContent) {
        selectedContent.classList.remove('hidden');
    }
    
    // Add active to clicked tab
    event.target.classList.add('active');
}

/**
 * Switch week tab
 */
function switchWeekTab(minggu) {
    // Update URL dengan query string
    const url = new URL(window.location);
    url.searchParams.set('minggu', minggu);
    window.location.href = url.toString();
}

// =============================================
// CHART (Simple Line Chart)
// =============================================

/**
 * Render simple line chart dengan Canvas
 */
function renderLineChart(canvasId, data) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;
    
    // Clear canvas
    ctx.clearRect(0, 0, width, height);
    
    // Setup
    const padding = 40;
    const chartWidth = width - padding * 2;
    const chartHeight = height - padding * 2;
    
    // Find max value
    const values = data.map(d => d.kwh);
    const maxValue = Math.max(...values);
    const minValue = Math.min(...values);
    
    // Calculate positions
    const points = data.map((d, i) => {
        const x = padding + (chartWidth / (data.length - 1)) * i;
        const y = padding + chartHeight - ((d.kwh - minValue) / (maxValue - minValue)) * chartHeight;
        return { x, y, label: d.label, value: d.kwh };
    });
    
    // Draw area fill
    ctx.fillStyle = 'rgba(0, 180, 216, 0.1)';
    ctx.beginPath();
    ctx.moveTo(points[0].x, height - padding);
    points.forEach(p => ctx.lineTo(p.x, p.y));
    ctx.lineTo(points[points.length - 1].x, height - padding);
    ctx.closePath();
    ctx.fill();
    
    // Draw line
    ctx.strokeStyle = '#00B4D8';
    ctx.lineWidth = 2;
    ctx.beginPath();
    points.forEach((p, i) => {
        if (i === 0) {
            ctx.moveTo(p.x, p.y);
        } else {
            ctx.lineTo(p.x, p.y);
        }
    });
    ctx.stroke();
    
    // Draw points
    points.forEach(p => {
        ctx.fillStyle = '#00B4D8';
        ctx.beginPath();
        ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
        ctx.fill();
    });
    
    // Draw axes
    ctx.strokeStyle = '#E5E7EB';
    ctx.lineWidth = 1;
    
    // Y-axis
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, height - padding);
    ctx.stroke();
    
    // X-axis
    ctx.beginPath();
    ctx.moveTo(padding, height - padding);
    ctx.lineTo(width - padding, height - padding);
    ctx.stroke();
    
    // Draw labels (sample)
    ctx.fillStyle = '#6B7280';
    ctx.font = '10px Inter';
    ctx.textAlign = 'center';
    
    // X-axis labels (setiap 5 hari)
    points.forEach((p, i) => {
        if (i % 5 === 0 || i === points.length - 1) {
            ctx.fillText(p.label, p.x, height - padding + 20);
        }
    });
}

// =============================================
// NAVIGATION
// =============================================

/**
 * Navigate bulan (prev/next)
 */
function navigateBulan(direction) {
    const url = new URL(window.location);
    let bulan = parseInt(url.searchParams.get('bulan') || new Date().getMonth() + 1);
    let tahun = parseInt(url.searchParams.get('tahun') || new Date().getFullYear());
    
    if (direction === 'prev') {
        bulan--;
        if (bulan < 1) {
            bulan = 12;
            tahun--;
        }
    } else {
        bulan++;
        if (bulan > 12) {
            bulan = 1;
            tahun++;
        }
    }
    
    url.searchParams.set('bulan', bulan);
    url.searchParams.set('tahun', tahun);
    window.location.href = url.toString();
}

// =============================================
// FORM VALIDATION
// =============================================

/**
 * Validasi form sebelum submit
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
            
            // Remove error class on input
            field.addEventListener('input', function() {
                this.classList.remove('error');
            }, { once: true });
        }
    });
    
    if (!isValid) {
        alert('Harap isi semua field yang wajib diisi!');
    }
    
    return isValid;
}

// =============================================
// AUTO DISMISS ALERT
// =============================================

/**
 * Auto dismiss alert setelah beberapa detik
 */
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000); // 5 detik
    });
});

// =============================================
// ROLE SELECTION (Register)
// =============================================

/**
 * Hanya boleh pilih 1 role
 */
function handleRoleCheckbox(clickedCheckbox) {
    const roleCheckboxes = document.querySelectorAll('input[name="role"]');
    
    roleCheckboxes.forEach(checkbox => {
        if (checkbox !== clickedCheckbox) {
            checkbox.checked = false;
        }
    });
}

// Add event listeners untuk role checkboxes
document.addEventListener('DOMContentLoaded', function() {
    const roleCheckboxes = document.querySelectorAll('input[name="role"]');
    
    roleCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            handleRoleCheckbox(this);
        });
    });
});

// =============================================
// SEARCH & FILTER
// =============================================

/**
 * Filter table berdasarkan search input
 */
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    const filter = input.value.toUpperCase();
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) { // Skip header
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell) {
                const textValue = cell.textContent || cell.innerText;
                if (textValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        rows[i].style.display = found ? '' : 'none';
    }
}

// =============================================
// CONSOLE LOG (Development)
// =============================================

console.log('%c⚡ Zenergy Kos', 'color: #FF8C42; font-size: 24px; font-weight: bold;');
console.log('%cSistem Manajemen Listrik Kos-kosan', 'color: #00B4D8; font-size: 14px;');