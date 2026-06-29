<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Iuran Warga RT</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Premium Custom Styles -->
    <style>
        :root {
            --bg-primary: #0a0b10;
            --bg-secondary: #12131a;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #f3f4f6;
            --text-secondary: #9ca3af;
            --accent-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --accent-hover: linear-gradient(135deg, #4f46e5 0%, #9333ea 100%);
            --color-success: #10b981;
            --color-success-bg: rgba(16, 185, 129, 0.15);
            --color-warning: #f59e0b;
            --color-warning-bg: rgba(245, 158, 11, 0.15);
            --color-danger: #ef4444;
            --color-danger-bg: rgba(239, 68, 68, 0.15);
            --font-main: 'Plus Jakarta Sans', sans-serif;
            --font-heading: 'Outfit', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: var(--font-main);
            min-height: 100vh;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(168, 85, 247, 0.15) 0%, transparent 40%);
            background-attachment: fixed;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header section */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .logo-area h1 {
            font-family: var(--font-heading);
            font-size: 2.2rem;
            font-weight: 700;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .logo-area p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .status-badge {
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: #818cf8;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            background-color: var(--color-success);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--color-success);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Dashboard layout grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Cards and containers */
        .glass-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            padding: 2rem;
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .glass-card:hover {
            border-color: rgba(168, 85, 247, 0.2);
        }

        .card-title {
            font-family: var(--font-heading);
            font-size: 1.35rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title svg {
            color: #a855f7;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: var(--text-primary);
            font-family: var(--font-main);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 10px rgba(99, 102, 241, 0.2);
            background: rgba(0, 0, 0, 0.3);
        }

        select.form-control option {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            font-family: var(--font-main);
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            gap: 0.5rem;
            width: 100%;
        }

        .btn-primary {
            background: var(--accent-gradient);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Tab buttons / filter group */
        .tab-group {
            display: flex;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            padding: 0.25rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--glass-border);
        }

        .tab-btn {
            flex: 1;
            padding: 0.6rem 1rem;
            font-family: var(--font-main);
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn.active {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        /* Widgets / Laporan Tunggakan */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .year-selector {
            width: auto;
            min-width: 120px;
            padding: 0.5rem;
        }

        .tunggakan-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .tunggakan-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s ease;
        }

        .tunggakan-card:hover {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.04);
        }

        .tunggakan-info h4 {
            font-family: var(--font-heading);
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .tunggakan-info p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        .tunggakan-amount {
            text-align: right;
        }

        .tunggakan-val {
            font-family: var(--font-heading);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--color-danger);
        }

        .tunggakan-badge-list {
            display: flex;
            gap: 0.35rem;
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }

        .tunggakan-month-badge {
            background: var(--color-danger-bg);
            color: #f87171;
            font-size: 0.75rem;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Table & Lists styling */
        .table-container {
            width: 100%;
            overflow-x: auto;
            margin-top: 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--glass-border);
        }

        td {
            padding: 1rem;
            font-size: 0.95rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            color: var(--text-primary);
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.01);
        }

        /* Badges status */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
            cursor: pointer;
        }

        .badge-pending {
            background: var(--color-warning-bg);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .badge-selesai {
            background: var(--color-success-bg);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        /* Delete button */
        .delete-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            transition: color 0.2s ease;
            padding: 0.25rem;
            border-radius: 4px;
        }

        .delete-btn:hover {
            color: var(--color-danger);
            background: var(--color-danger-bg);
        }

        /* Toast Notifications */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: rgba(18, 19, 26, 0.95);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 1000;
            transform: translateY(150%);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .toast.show {
            transform: translateY(0);
        }

        .toast-success {
            border-left: 4px solid var(--color-success);
        }

        .toast-success svg {
            color: var(--color-success);
        }

        .toast-message {
            color: var(--text-primary);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Loading Placeholder states */
        .loading-text {
            color: var(--text-secondary);
            text-align: center;
            padding: 2rem;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="logo-area">
                <h1>SI-Iuran RT</h1>
                <p>Digitalisasi Pembayaran & Laporan Tunggakan Warga</p>
            </div>
            <div class="status-badge" id="system-status">
                <span class="status-indicator"></span>
                <span>Laragon MySQL Connected</span>
            </div>
        </header>

        <!-- Main Dashboard Grid -->
        <div class="dashboard-grid">
            
            <!-- LEFT PANEL: Input Form -->
            <div class="glass-card">
                <h2 class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4z"></path></svg>
                    Pencatatan Iuran
                </h2>

                <form id="iuran-form">
                    <!-- Warga Selector -->
                    <div class="form-group">
                        <label for="warga_id">Pilih Warga</label>
                        <select id="warga_id" class="form-control" required>
                            <option value="" disabled selected>Pilih warga...</option>
                        </select>
                    </div>

                    <!-- Bulan Input -->
                    <div class="form-group">
                        <label for="bulan">Bulan (Format YYYY-MM atau YYYY-MM-DD)</label>
                        <input type="text" id="bulan" class="form-control" placeholder="Contoh: 2024-04" required>
                    </div>

                    <!-- Jumlah Iuran Input -->
                    <div class="form-group">
                        <label for="jumlah_iuran">Jumlah Iuran (Rp)</label>
                        <input type="number" id="jumlah_iuran" class="form-control" value="50000" min="0" required>
                    </div>

                    <!-- Status Selector -->
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" class="form-control" required>
                            <option value="pending" selected>Pending</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" id="btn-submit">
                        Simpan Data Iuran
                    </button>
                </form>
            </div>

            <!-- RIGHT PANEL: Laporan & Table List -->
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                
                <!-- TOP RIGHT: Widget Laporan Tunggakan -->
                <div class="glass-card">
                    <div class="report-header">
                        <h2 class="card-title" style="margin-bottom: 0;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                            Laporan Tunggakan Warga
                        </h2>
                        <select id="report-year" class="form-control year-selector">
                            <option value="2024" selected>Tahun 2024</option>
                            <option value="2025">Tahun 2025</option>
                            <option value="2026">Tahun 2026</option>
                        </select>
                    </div>

                    <div class="tunggakan-list" id="tunggakan-container">
                        <!-- Loaded dynamically -->
                        <div class="loading-text">Memuat laporan tunggakan...</div>
                    </div>
                </div>

                <!-- BOTTOM RIGHT: List of All Iuran -->
                <div class="glass-card">
                    <h2 class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        Daftar Transaksi Iuran
                    </h2>

                    <!-- Filter / Tab toggle (All, Pending, Selesai) -->
                    <div class="tab-group">
                        <button class="tab-btn active" data-filter="all">Semua</button>
                        <button class="tab-btn" data-filter="pending">Pending</button>
                        <button class="tab-btn" data-filter="selesai">Selesai</button>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Warga</th>
                                    <th>Alamat</th>
                                    <th>Bulan</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="iuran-table-body">
                                <tr>
                                    <td colspan="6" class="loading-text">Memuat daftar iuran...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Notification Toast -->
    <div class="toast toast-success" id="toast-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <div class="toast-message" id="toast-message">Pesan sukses disini</div>
    </div>

    <!-- Script SPA -->
    <script>
        // DOM Elements
        const wargaSelect = document.getElementById('warga_id');
        const iuranForm = document.getElementById('iuran-form');
        const iuranTableBody = document.getElementById('iuran-table-body');
        const tunggakanContainer = document.getElementById('tunggakan-container');
        const reportYearSelect = document.getElementById('report-year');
        const tabButtons = document.querySelectorAll('.tab-btn');
        const toast = document.getElementById('toast-success');
        const toastMsg = document.getElementById('toast-message');

        let allIurans = [];
        let currentFilter = 'all';

        // Load Warga list
        async function fetchWarga() {
            try {
                const response = await fetch('/api/warga');
                const result = await response.json();
                
                wargaSelect.innerHTML = '<option value="" disabled selected>Pilih warga...</option>';
                result.data.forEach(warga => {
                    const opt = document.createElement('option');
                    opt.value = warga.id;
                    opt.textContent = `${warga.nama} (${warga.alamat})`;
                    wargaSelect.appendChild(opt);
                });
            } catch (err) {
                console.error("Gagal mengambil data warga:", err);
            }
        }

        // Show Toast Notification
        function showNotification(message) {
            toastMsg.textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Fetch and render iurans
        async function fetchIurans() {
            try {
                const response = await fetch('/api/iuran');
                const result = await response.json();
                allIurans = result.data;
                renderIuranTable();
            } catch (err) {
                console.error("Gagal mengambil data iuran:", err);
                iuranTableBody.innerHTML = '<tr><td colspan="6" class="loading-text" style="color:var(--color-danger)">Gagal memuat data dari server.</td></tr>';
            }
        }

        // Render Iuran table with filtering
        function renderIuranTable() {
            const filtered = allIurans.filter(item => {
                if (currentFilter === 'all') return true;
                return item.status === currentFilter;
            });

            if (filtered.length === 0) {
                iuranTableBody.innerHTML = `<tr><td colspan="6" class="loading-text">Tidak ada data transaksi (${currentFilter}).</td></tr>`;
                return;
            }

            iuranTableBody.innerHTML = '';
            filtered.forEach(item => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="font-weight:600;">${item.warga ? item.warga.nama : 'Tidak diketahui'}</td>
                    <td>${item.warga ? item.warga.alamat : '-'}</td>
                    <td>${item.bulan}</td>
                    <td style="font-family: var(--font-heading); font-weight:600;">Rp ${parseInt(item.jumlah_iuran).toLocaleString('id-ID')}</td>
                    <td>
                        <span class="badge ${item.status === 'selesai' ? 'badge-selesai' : 'badge-pending'}" onclick="toggleStatus(${item.id}, '${item.status}')">
                            ${item.status}
                        </span>
                    </td>
                    <td>
                        <button class="delete-btn" onclick="deleteIuran(${item.id})" title="Hapus transaksi">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                        </button>
                    </td>
                `;
                iuranTableBody.appendChild(tr);
            });
        }

        // Toggle Iuran Status (Pending <=> Selesai)
        async function toggleStatus(id, currentStatus) {
            const nextStatus = currentStatus === 'selesai' ? 'pending' : 'selesai';
            try {
                const response = await fetch(`/api/iuran/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ status: nextStatus })
                });

                if (response.ok) {
                    showNotification("Data iuran berhasil diperbarui");
                    fetchIurans();
                    fetchTunggakan();
                }
            } catch (err) {
                console.error("Gagal mengupdate status:", err);
            }
        }

        // Delete Iuran Record
        async function deleteIuran(id) {
            if (!confirm("Apakah Anda yakin ingin menghapus data iuran ini?")) return;
            try {
                const response = await fetch(`/api/iuran/${id}`, {
                    method: 'DELETE'
                });

                if (response.ok) {
                    showNotification("Data iuran berhasil dihapus");
                    fetchIurans();
                    fetchTunggakan();
                }
            } catch (err) {
                console.error("Gagal menghapus data iuran:", err);
            }
        }

        // Fetch and render Tunggakan report
        async function fetchTunggakan() {
            const year = reportYearSelect.value;
            try {
                const response = await fetch(`/api/iuran/tunggakan/${year}`);
                const result = await response.json();
                renderTunggakan(result.data);
            } catch (err) {
                console.error("Gagal mengambil data tunggakan:", err);
                tunggakanContainer.innerHTML = '<div class="loading-text" style="color:var(--color-danger)">Gagal memuat laporan tunggakan.</div>';
            }
        }

        // Render Tunggakan widgets
        function renderTunggakan(data) {
            if (data.length === 0) {
                tunggakanContainer.innerHTML = '<div class="loading-text">Tidak ada tunggakan pembayaran pada tahun ini.</div>';
                return;
            }

            tunggakanContainer.innerHTML = '';
            data.forEach(item => {
                const card = document.createElement('div');
                card.className = 'tunggakan-card';
                
                const badgesHtml = item.detail_tunggakan.map(month => `
                    <span class="tunggakan-month-badge">${month}</span>
                `).join('');

                card.innerHTML = `
                    <div class="tunggakan-info">
                        <h4>${item.nama}</h4>
                        <div class="tunggakan-badge-list">
                            ${badgesHtml}
                        </div>
                    </div>
                    <div class="tunggakan-amount">
                        <div class="tunggakan-val">Rp ${parseInt(item.total_tunggakan).toLocaleString('id-ID')}</div>
                        <p style="font-size:0.75rem; color:var(--text-secondary);">tunggakan</p>
                    </div>
                `;
                tunggakanContainer.appendChild(card);
            });
        }

        // Handle Form Submit
        iuranForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                id_warga: document.getElementById('warga_id').value,
                bulan: document.getElementById('bulan').value,
                jumlah_iuran: document.getElementById('jumlah_iuran').value,
                status: document.getElementById('status').value
            };

            try {
                const response = await fetch('/api/iuran', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (response.ok) {
                    showNotification("Data iuran berhasil ditambahkan");
                    iuranForm.reset();
                    document.getElementById('status').value = 'pending';
                    document.getElementById('jumlah_iuran').value = '50000';
                    
                    fetchIurans();
                    fetchTunggakan();
                } else {
                    const errResult = await response.json();
                    alert("Error: " + JSON.stringify(errResult.errors || errResult.message));
                }
            } catch (err) {
                console.error("Gagal menambahkan iuran:", err);
            }
        });

        // Tab Toggle handler
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tabButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentFilter = btn.getAttribute('data-filter');
                renderIuranTable();
            });
        });

        // Report year change handler
        reportYearSelect.addEventListener('change', () => {
            fetchTunggakan();
        });

        // Initialize SPA Page
        window.addEventListener('DOMContentLoaded', () => {
            fetchWarga();
            fetchIurans();
            fetchTunggakan();
        });
    </script>
</body>
</html>
