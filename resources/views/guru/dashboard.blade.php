<x-app-layout>
    <style>
        /* Container Utama */
        .guru-container {
            display: flex !important;
            flex-direction: column !important;
            gap: 2rem !important;
            padding: 2rem !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
        }

        /* Kartu Statistik */
        .stat-card {
            background: white !important;
            padding: 1.5rem 2rem !important;
            border-radius: 24px !important;
            border-left: 8px solid #2563eb !important;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05) !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            width: 100% !important;
        }

        /* Search Bar - Diperbaiki agar huruf terlihat jelas */
        .search-wrapper {
            position: relative;
            width: 100%;
            max-width: 400px;
        }
        
        .search-input {
            width: 100% !important;
            padding: 0.75rem 1rem 0.75rem 3rem !important;
            border-radius: 15px !important;
            border: 2px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            /* Warna Huruf Hitam Pekat */
            color: #000000 !important; 
            font-size: 15px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }

        .search-input::placeholder {
            color: #94a3b8 !important;
            font-weight: 400 !important;
        }

        .search-input:focus {
            border-color: #ffffff !important;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.2) !important;
            outline: none !important;
            color: #000000 !important;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #2563eb;
            z-index: 10;
        }

        /* Container Tabel */
        .monitor-card {
            background: white !important;
            border-radius: 28px !important;
            overflow: hidden !important;
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.08) !important;
            border: 1px solid #f1f5f9 !important;
        }

        .table-header-blue {
            background: #2563eb !important;
            padding: 1.5rem 2rem !important;
            color: white !important;
            display: flex !important;
            flex-wrap: wrap !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 1rem;
        }

        /* Layout Tabel Lurus Presisi */
        table {
            width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        th {
            background: #f8fafc !important;
            padding: 1.25rem 2rem !important;
            text-align: left !important;
            font-size: 11px !important;
            text-transform: uppercase !important;
            color: #94a3b8 !important;
            font-weight: 800 !important;
            border-bottom: 2px solid #f1f5f9 !important;
        }

        td {
            padding: 1.5rem 2rem !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 14px !important;
            vertical-align: middle !important;
        }

        /* Pengaturan Lebar Kolom */
        .col-nama { width: 35% !important; }
        .col-waktu { width: 20% !important; text-align: center !important; }
        .col-foto { width: 25% !important; text-align: center !important; }
        .col-status { width: 20% !important; text-align: right !important; }

        .img-monitor {
            width: 55px !important;
            height: 55px !important;
            object-fit: cover !important;
            border-radius: 12px !important;
            border: 2px solid #f1f5f9 !important;
            margin: 0 auto !important;
            display: block !important;
        }

        .avatar-placeholder {
            width: 50px !important;
            height: 50px !important;
            background: #eff6ff !important;
            color: #2563eb !important;
            border-radius: 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-weight: 800 !important;
            margin: 0 auto !important;
        }

        .badge-status {
            padding: 6px 14px !important;
            border-radius: 10px !important;
            font-size: 10px !important;
            font-weight: 800 !important;
            display: inline-block !important;
        }

        /* Animasi data baru */
        .new-entry {
            animation: slideDown 0.5s ease-out;
            background-color: #f0f7ff !important;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="py-10 bg-slate-50 min-h-screen font-sans">
        <div class="guru-container">
            
            <div class="stat-card">
                <div>
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">Total Hadir Hari Ini</p>
                    <h3 class="text-4xl font-black text-slate-800" id="count-hadir">{{ $data_absen->count() }}</h3>
                </div>
                <div class="bg-blue-50 p-4 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>

            <div class="monitor-card">
                <div class="table-header-blue">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 bg-red-400 rounded-full animate-ping"></div>
                        <h3 class="font-bold text-sm tracking-widest uppercase text-white">Live Monitoring</h3>
                    </div>

                    <div class="search-wrapper">
                        <svg class="search-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari Nama atau NIS..." class="search-input shadow-sm">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table id="attendanceTable">
                        <thead>
                            <tr>
                                <th class="col-nama">Nama Siswa</th>
                                <th class="col-waktu">Jam Masuk</th>
                                <th class="col-foto">Bukti Visual</th>
                                <th class="col-status">Status</th>
                            </tr>
                        </thead>
                        <tbody id="absensi-list">
                            @forelse($data_absen as $row)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="col-nama">
                                    <div class="student-name font-bold text-slate-700">{{ $row->user->name }}</div>
                                    <div class="student-nis text-[10px] text-slate-400 mt-1 uppercase font-semibold">NIS: {{ $row->user->nis ?? '-' }}</div>
                                </td>
                                <td class="col-waktu">
                                    <span class="font-black text-slate-500">{{ $row->jam_masuk }}</span>
                                </td>
                                <td class="col-foto">
                                    @if($row->foto_absen)
                                        <img src="{{ asset('storage/absensi/' . $row->foto_absen) }}" class="img-monitor shadow-sm">
                                    @else
                                        <div class="avatar-placeholder">
                                            {{ strtoupper(substr($row->user->name, 0, 2)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="col-status">
                                    <span class="badge-status {{ $row->status == 'hadir' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                        {{ strtoupper($row->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr id="noDataRow">
                                <td colspan="4" class="text-center py-20 text-slate-300 italic">Belum ada aktivitas presensi hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi Pencarian
        function searchTable() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toLowerCase();
            let table = document.getElementById("attendanceTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                if (tr[i].id === 'noDataRow') continue;
                
                let nameTd = tr[i].getElementsByClassName("student-name")[0];
                let nisTd = tr[i].getElementsByClassName("student-nis")[0];
                
                if (nameTd || nisTd) {
                    let nameText = nameTd.textContent || nameTd.innerText;
                    let nisText = nisTd.textContent || nisTd.innerText;
                    
                    if (nameText.toLowerCase().indexOf(filter) > -1 || nisText.toLowerCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }

        // Live Feed dari Reverb/Pusher
        window.addEventListener('DOMContentLoaded', () => {
            if(window.Echo) {
                window.Echo.channel('monitoring-absen')
                    .listen('.absen.hadir', (e) => {
                        const list = document.getElementById('absensi-list');
                        const emptyRow = document.getElementById('noDataRow');
                        if (emptyRow) emptyRow.remove();

                        const newRow = `
                            <tr class="new-entry hover:bg-slate-50">
                                <td class="col-nama">
                                    <div class="student-name font-bold text-slate-700">${e.absen.user.name}</div>
                                    <div class="student-nis text-[10px] text-slate-400 mt-1 uppercase font-semibold">NIS: ${e.absen.user.nis || '-'}</div>
                                </td>
                                <td class="col-waktu">
                                    <span class="font-black text-slate-500">${e.absen.jam_masuk}</span>
                                </td>
                                <td class="col-foto">
                                    <img src="/storage/absensi/${e.absen.foto_absen}" class="img-monitor shadow-sm">
                                </td>
                                <td class="col-status">
                                    <span class="badge-status ${e.absen.status == 'hadir' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'}">
                                        ${e.absen.status.toUpperCase()}
                                    </span>
                                </td>
                            </tr>
                        `;
                        list.insertAdjacentHTML('afterbegin', newRow);
                        const counter = document.getElementById('count-hadir');
                        counter.innerText = parseInt(counter.innerText) + 1;
                    });
            }
        });
    </script>
</x-app-layout>