<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil SPK - STIKOM Bali</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: white;
            color: #1e293b;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0 !important;
                background-color: white !important;
            }
            .print-border {
                border: none !important;
            }
        }
    </style>
</head>
<body class="p-8 antialiased min-h-screen flex flex-col justify-between">

    <div class="max-w-4xl mx-auto w-full space-y-8 flex-1 print-border">
        <!-- Floating Actions Panel -->
        <div class="no-print bg-slate-50 border border-slate-200 p-4 rounded-xl flex items-center justify-between shadow-sm mb-6">
            <div class="flex items-center space-x-2">
                <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center transition">
                    <i class="fa-solid fa-arrow-left mr-1.5"></i> Back to Dashboard
                </a>
            </div>
            <button onclick="window.print();" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-5 rounded-lg text-sm transition flex items-center shadow-md shadow-blue-200">
                <i class="fa-solid fa-print mr-2"></i> Print Report
            </button>
        </div>

        <!-- Document Header / Kop Surat -->
        <div class="border-b-4 border-double border-slate-900 pb-6 text-center space-y-2 relative">
            <h1 class="text-2xl font-bold text-slate-950 uppercase tracking-wide">STIKOM BALI</h1>
            <p class="text-xs text-slate-500 font-medium">Jl. Raya Puputan Renon No.86, Denpasar, Bali 80234 | Telp: (0361) 244452</p>
            <h2 class="text-base font-bold text-slate-800 tracking-wider uppercase mt-3">Laporan Akhir Sistem Pendukung Keputusan</h2>
            <p class="text-sm font-semibold text-blue-600">Metode Pemilihan Supplier: AHP & TOPSIS Pipeline</p>
            
            <div class="absolute right-4 top-0 w-16 h-16 border-2 border-slate-300 rounded-lg flex items-center justify-center text-slate-350 text-3xl font-bold font-serif opacity-30 select-none">
                SB
            </div>
        </div>

        <!-- Meta Details -->
        <div class="grid grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200 font-medium">
            <div class="space-y-1">
                <p class="text-slate-400">Dibuat Oleh:</p>
                <p class="text-slate-800 font-bold">Sistem Pendukung Keputusan STIKOM</p>
                <p class="text-slate-400 mt-2">Tanggal Laporan:</p>
                <p class="text-slate-800 font-bold">{{ date('d F Y, H:i') }} WITA</p>
            </div>
            <div class="space-y-1 text-right">
                <p class="text-slate-400">Total Kriteria:</p>
                <p class="text-slate-800 font-bold">{{ count($criteria) }} Kriteria (AHP)</p>
                <p class="text-slate-400 mt-2">Total Alternatif:</p>
                <p class="text-slate-800 font-bold">{{ count($suppliers) }} Supplier (TOPSIS)</p>
            </div>
        </div>

        <!-- 1. Criteria Weights (AHP) Table -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-slate-800 border-b border-slate-200 pb-1.5 uppercase tracking-wide">1. Hasil Bobot Kriteria (Analytic Hierarchy Process)</h3>
            <table class="w-full text-left text-xs border-collapse border border-slate-250">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-250 font-bold text-slate-700 uppercase">
                        <th class="py-2.5 px-4 border border-slate-250">Kode</th>
                        <th class="py-2.5 px-4 border border-slate-250">Nama Kriteria</th>
                        <th class="py-2.5 px-4 border border-slate-250">Tipe Kriteria</th>
                        <th class="py-2.5 px-4 border border-slate-250 text-right">Bobot Prioritas (Wj)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $c)
                        <tr class="hover:bg-slate-50/20">
                            <td class="py-2 px-4 border border-slate-250 font-mono font-bold">{{ $c->code }}</td>
                            <td class="py-2 px-4 border border-slate-250 font-semibold">{{ $c->name }}</td>
                            <td class="py-2 px-4 border border-slate-250 capitalize font-medium">{{ $c->type }}</td>
                            <td class="py-2 px-4 border border-slate-250 text-right font-mono">{{ number_format($c->weight, 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- 2. Final Rankings (TOPSIS) Table -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-slate-800 border-b border-slate-200 pb-1.5 uppercase tracking-wide">2. Hasil Peringkat Akhir (TOPSIS Preference Score)</h3>
            <table class="w-full text-left text-xs border-collapse border border-slate-250">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-250 font-bold text-slate-700 uppercase">
                        <th class="py-2.5 px-4 border border-slate-250 text-center w-16">Peringkat</th>
                        <th class="py-2.5 px-4 border border-slate-250">Nama Supplier</th>
                        <th class="py-2.5 px-4 border border-slate-250 text-center font-mono">D+ (Jarak Positif)</th>
                        <th class="py-2.5 px-4 border border-slate-250 text-center font-mono">D- (Jarak Negatif)</th>
                        <th class="py-2.5 px-4 border border-slate-250 text-right font-mono">Nilai Preferensi (Vi)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rankings as $rank)
                        <tr class="{{ $rank['rank'] === 1 ? 'bg-blue-50/20 font-bold' : '' }}">
                            <td class="py-2 px-4 border border-slate-250 text-center font-bold">{{ $rank['rank'] }}</td>
                            <td class="py-2 px-4 border border-slate-250">{{ $rank['supplier_name'] }}</td>
                            <td class="py-2 px-4 border border-slate-250 text-center font-mono text-slate-500">{{ number_format($rank['d_plus'], 4) }}</td>
                            <td class="py-2 px-4 border border-slate-250 text-center font-mono text-slate-500">{{ number_format($rank['d_minus'], 4) }}</td>
                            <td class="py-2 px-4 border border-slate-250 text-right font-mono text-blue-600 font-bold">{{ number_format($rank['score'], 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <p class="text-[10px] text-slate-400 leading-relaxed italic mt-2">
                * Keterangan: Nilai Preferensi (Vi) berkisar antara 0 sampai 1. Nilai yang mendekati 1 menunjukkan alternatif terbaik yang terpilih berdasarkan kriteria-kriteria yang ditentukan. Supplier rekomendasi utama adalah **{{ $rankings[0]['supplier_name'] ?? 'N/A' }}** dengan skor preferensi sebesar **{{ number_format($rankings[0]['score'] ?? 0, 4) }}**.
            </p>
        </div>

        <!-- Signatures / Tanda Tangan -->
        <div class="pt-16 grid grid-cols-2 gap-4 text-xs font-semibold text-center">
            <div>
                <p>Mengetahui,</p>
                <p class="mt-1 text-slate-400">Kepala Bagian Pengadaan</p>
                <div class="h-20"></div>
                <p class="underline font-bold text-slate-800">Budi Santoso, M.T.</p>
                <p class="text-slate-400 font-normal">NIP. 19820512 201012 1 002</p>
            </div>
            <div>
                <p>Denpasar, {{ date('d F Y') }}</p>
                <p class="mt-1 text-slate-400">Petugas Pengolah Data</p>
                <div class="h-20"></div>
                <p class="underline font-bold text-slate-800">{{ Auth::user()->name }}</p>
                <p class="text-slate-400 font-normal">Administrator SPK</p>
            </div>
        </div>
    </div>

    <!-- Printable Footer -->
    <div class="text-center text-[10px] text-slate-350 pt-8 no-print">
        Generated automatically by STIKOM Bali DSS. Press CTRL+P to print this document.
    </div>

</body>
</html>
