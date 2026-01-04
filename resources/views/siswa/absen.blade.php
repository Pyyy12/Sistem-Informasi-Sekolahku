<x-app-layout>
    <style>
        /* Container utama menggunakan Grid Responsive */
        .wrapper-absen {
            display: grid !important;
            grid-template-columns: 1fr !important; /* Default Mobile: 1 kolom */
            gap: 2rem !important;
            width: 100% !important;
            max-width: 1000px !important;
            margin: 0 auto !important;
            padding: 20px !important;
        }

        /* Jika layar lebar (Desktop), bagi jadi 2 kolom */
        @media (min-width: 1024px) {
            .wrapper-absen {
                grid-template-columns: 1.5fr 1fr !important; 
            }
        }

        /* Styling Kotak Kamera */
        .box-kamera-wrapper {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
        }

        .box-kamera {
            width: 100% !important;
            max-width: 500px !important;
            aspect-ratio: 4/3 !important;
            background: #000 !important;
            border: 6px solid #ffffff !important;
            border-radius: 24px !important;
            overflow: hidden !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1) !important;
            margin-bottom: 25px !important;
        }

        video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }

        /* Styling Tombol Biru */
        .tombol-biru {
            width: 100% !important;
            max-width: 500px !important;
            background-color: #2563eb !important;
            color: white !important;
            padding: 1.25rem !important;
            font-size: 1.125rem !important;
            font-weight: 800 !important;
            border-radius: 16px !important;
            border: none !important;
            border-bottom: 6px solid #1e3a8a !important;
            cursor: pointer !important;
            transition: all 0.2s !important;
            text-transform: uppercase !important;
            letter-spacing: 1px !important;
        }

        .tombol-biru:active {
            transform: translateY(4px) !important;
            border-bottom-width: 2px !important;
        }

        /* Styling Kartu Riwayat */
        .card-riwayat {
            background: white !important;
            border-radius: 24px !important;
            padding: 1.5rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            height: fit-content !important;
        }

        .status-badge {
            padding: 4px 12px !important;
            border-radius: 8px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
        }
    </style>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="wrapper-absen">
            
            <div class="box-kamera-wrapper">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Presensi Digital</h1>
                    <p class="text-slate-500 text-sm italic font-medium">Silakan ambil foto untuk verifikasi</p>
                </div>

                <div class="box-kamera shadow-blue-100">
                    <video id="video" autoplay playsinline></video>
                    <canvas id="canvas" style="display:none;"></canvas>
                </div>

                <form action="{{ route('siswa.simpan') }}" method="POST" id="formAbsen" class="w-full flex justify-center">
                    @csrf
                    <input type="hidden" name="image" id="image-tag">
                    <button type="button" onclick="capture()" class="tombol-biru">
                        Ambil Foto & Absen
                    </button>
                </form>
            </div>

            <div class="card-riwayat">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                    <h2 class="font-black text-slate-700 uppercase tracking-widest text-sm italic">Riwayat Hari Ini</h2>
                    <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-1 rounded font-bold uppercase">{{ date('d M Y') }}</span>
                </div>

                <div class="space-y-3">
                    @forelse($riwayat as $row)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase">Jam Masuk</p>
                                <p class="text-lg font-black text-slate-700">{{ $row->jam_masuk }}</p>
                            </div>
                            <div class="text-right">
                                @if($row->status == 'hadir')
                                    <span class="status-badge bg-green-100 text-green-700">Hadir</span>
                                @else
                                    <span class="status-badge bg-red-100 text-red-700">Terlambat</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <p class="text-gray-400 italic text-sm">Belum ada data absen.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const imageTag = document.getElementById('image-tag');

        navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false })
            .then(function(stream) {
                video.srcObject = stream;
            })
            .catch(function(err) {
                console.log("Kamera error: " + err);
            });

        function capture() {
            const context = canvas.getContext('2d');
            canvas.width = 640;
            canvas.height = 480;
            context.drawImage(video, 0, 0, 640, 480);
            
            const dataURL = canvas.toDataURL('image/png');
            imageTag.value = dataURL;

            Swal.fire({
                title: 'Konfirmasi',
                text: "Kirim absen sekarang?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'YA, KIRIM',
                cancelButtonText: 'BATAL'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('formAbsen').submit();
                }
            });
        }
    </script>
</x-app-layout>