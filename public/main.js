// ========================================
// IBIZA BARBERSHOP - MAIN JAVASCRIPT FILE
// ========================================
// Semua JavaScript untuk seluruh aplikasi

// ========================================
// 1. PRICE LIST PAGE FUNCTIONS
// ========================================

function initPriceListFunctions() {
    // Add service
    document.querySelectorAll('.btn-add').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            const harga = this.dataset.harga;
            
            addService(id, nama, harga);
        });
    });
    
    // Remove service
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove')) {
            const id = e.target.closest('.btn-remove').dataset.id;
            removeService(id);
        }
    });
}

function addService(id, nama, harga) {
    fetch(window.location.pathname, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=add&id_layanan=' + id + '&nama_layanan=' + encodeURIComponent(nama) + '&harga_layanan=' + harga
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateUI(data);
        }
    })
    .catch(error => console.error('Error:', error));
}

function removeService(id) {
    fetch(window.location.pathname, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=remove&id_layanan=' + id
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateUI(data);
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateUI(data) {
    // Reload halaman untuk update UI
    location.reload();
}

function continueToLocation() {
    window.location.href = 'location.php';
}

// ========================================
// 2. LOCATION PAGE FUNCTIONS
// ========================================

function initLocationFunctions() {
    // Branch selection radio buttons
    document.querySelectorAll('input[name="branch"]').forEach(radio => {
        radio.addEventListener('change', function() {
            selectBranch(this.value);
        });
    });
    
    // Product add/remove handlers
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-add-product')) {
            const productCard = e.target.closest('.product-card');
            const id = productCard.dataset.id;
            const nama = productCard.dataset.nama;
            const harga = productCard.dataset.harga;
            addProduct(id, nama, harga);
        }
        
        if (e.target.closest('.btn-remove-product')) {
            const id = e.target.closest('.btn-remove-product').dataset.id;
            removeProduct(id);
        }
    });
}

function selectBranch(id) {
    fetch('location.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=select_cabang&id_cabang=' + id
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI - enable continue button
            const btnContinue = document.getElementById('btnContinue');
            if (btnContinue) {
                btnContinue.disabled = false;
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

function addProduct(id, nama, harga) {
    const qtyInput = document.querySelector(`.product-card[data-id="${id}"] input[name="qty"]`);
    const qty = qtyInput ? parseInt(qtyInput.value) || 1 : 1;
    
    fetch('location.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=add_product&id_produk=' + id + '&nama_produk=' + encodeURIComponent(nama) + '&harga_produk=' + harga + '&qty=' + qty
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function removeProduct(id) {
    fetch('location.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=remove_product&id_produk=' + id
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function continueToTransaction() {
    const selectedBranch = document.querySelector('input[name="branch"]:checked');
    if (!selectedBranch) {
        alert('Pilih cabang terlebih dahulu!');
        return;
    }
    window.location.href = 'transaction.php';
}

// ========================================
// 3. TRANSACTION PAGE FUNCTIONS
// ========================================

function handleTransactionSubmit(event) {
    event.preventDefault();
    
    const staffId = document.getElementById('id_pegawai')?.value;
    const date = document.getElementById('tanggal_kedatangan')?.value;
    const method = document.getElementById('metode_pembayaran')?.value;
    
    if (!staffId || !date || !method) {
        alert('Lengkapi semua data terlebih dahulu!');
        return false;
    }
    
    return true;
}

// ========================================
// 4. RECEIPT PAGE FUNCTIONS
// ========================================

function printReceipt() {
    window.print();
}

function backToDashboard() {
    window.location.href = 'client_dashboard.php';
}

// ========================================
// 5. ADMIN DASHBOARD FUNCTIONS
// ========================================

function confirmDelete(message = 'Yakin ingin menghapus data ini?') {
    return confirm(message);
}

function initAdminFunctions() {
    // Set today's date as min for date inputs
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (input.hasAttribute('data-min-today')) {
            const today = new Date().toISOString().split('T')[0];
            input.min = today;
        }
    });
}

// ========================================
// 6. GENERAL FORM FUNCTIONS
// ========================================

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^\d{10,15}$/;
    return re.test(phone.replace(/\D/g, ''));
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

// ========================================
// 7. UTILITY FUNCTIONS
// ========================================

function showAlert(message, type = 'info') {
    // type: 'success', 'error', 'warning', 'info'
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 6px;
        background: ${getAlertColor(type)};
        color: white;
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

function getAlertColor(type) {
    const colors = {
        success: '#4caf50',
        error: '#f44336',
        warning: '#ff9800',
        info: '#2196f3'
    };
    return colors[type] || colors.info;
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('Disalin ke clipboard!', 'success');
    }).catch(err => {
        console.error('Gagal copy:', err);
    });
}

// ========================================
// 8. PAGE INITIALIZATION
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    // Detect current page and initialize appropriate functions
    const path = window.location.pathname;
    
    if (path.includes('price_list.php')) {
        initPriceListFunctions();
    } else if (path.includes('location.php')) {
        initLocationFunctions();
    } else if (path.includes('admin_dashboard.php')) {
        initAdminFunctions();
    } else if (path.includes('transaction.php')) {
        // Transaction form already has inline handler
    } else if (path.includes('receipt.php')) {
        // Receipt page ready
    }
});

// ========================================
// 9. LOGIN PAGE FUNCTIONS (jika diperlukan)
// ========================================

function handleLoginSubmit(event) {
    event.preventDefault();
    
    const username = document.getElementById('username')?.value;
    const password = document.getElementById('password')?.value;
    
    if (!username || !password) {
        showAlert('Username dan password harus diisi!', 'error');
        return false;
    }
    
    return true;
}

// ========================================
// 10. RESPONSIVE MENU TOGGLE (jika ada)
// ========================================

function toggleMobileMenu() {
    const navMenu = document.querySelector('.navbar-menu');
    if (navMenu) {
        navMenu.classList.toggle('active');
    }
}

// ========================================
// END OF MAIN.JS
// ========================================
