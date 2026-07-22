<x-layout.app>
    
    <section class="relative py-32 md:py-40 px-6 md:px-12 bg-surface-container-lowest min-h-screen overflow-hidden">
        <!-- Premium Light Background Effects -->
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary/[0.04] rounded-full blur-[100px] -translate-y-1/4 translate-x-1/4 pointer-events-none z-0"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-secondary/[0.05] rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4 pointer-events-none z-0"></div>
        
        <!-- Subtle Texture Overlay -->
        <div class="absolute inset-0 z-0 opacity-50" style="background-image: radial-gradient(circle at 2px 2px, rgba(0,0,0,0.03) 1px, transparent 0); background-size: 32px 32px;"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <h2 class="font-sans text-3xl md:text-4xl font-bold text-on-background">Simulasi Pinjaman</h2>
                <p class="font-sans text-on-surface-variant leading-relaxed">Lakukan simulasi pinjaman Anda dengan kalkulator pintar kami. Dapatkan estimasi rincian angsuran per bulan secara instan.</p>
            </div>

            <div class="w-full">
                <!-- Form Kalkulator -->
                <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 md:p-10 border border-outline-variant/40 mb-12 relative z-10">
                    <form id="simulasiForm" class="space-y-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Jumlah Pinjaman -->
                            <div class="md:col-span-2">
                                <label for="jumlah_pinjaman" class="block text-sm font-bold text-on-background mb-2">Jumlah Pinjaman</label>
                                <div class="flex items-center bg-white border border-outline-variant/60 rounded-xl px-5 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all duration-300">
                                    <span class="text-on-surface-variant font-bold pr-3">Rp</span>
                                    <input type="text" id="jumlah_pinjaman" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full py-4 bg-transparent text-on-background font-bold text-xl focus:ring-0 p-0 m-0" value="10.000.000" oninput="formatCurrencyInput(this)">
                                </div>
                            </div>

                            <!-- Jangka Waktu -->
                            <div>
                                <label for="jangka_waktu" class="block text-sm font-bold text-on-background mb-2">Tenor (Jangka Waktu)</label>
                                <div class="flex items-center bg-white border border-outline-variant/60 rounded-xl px-5 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all duration-300">
                                    <input type="number" id="jangka_waktu" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full py-4 bg-transparent text-on-background font-bold text-lg focus:ring-0 p-0 m-0" value="24" min="1">
                                    <span class="text-on-surface-variant font-bold pl-3">Bulan</span>
                                </div>
                            </div>

                            <!-- Suku Bunga -->
                            <div>
                                <label for="suku_bunga" class="block text-sm font-bold text-on-background mb-2">Suku Bunga</label>
                                <div class="flex items-center bg-white border border-outline-variant/60 rounded-xl px-5 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all duration-300">
                                    <input type="number" id="suku_bunga" step="0.1" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full py-4 bg-transparent text-on-background font-bold text-lg focus:ring-0 p-0 m-0" value="18" min="0">
                                    <span class="text-on-surface-variant font-bold whitespace-nowrap pl-3">% / tahun</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tipe Angsuran -->
                        <div>
                            <label for="tipe_angsuran" class="block text-sm font-bold text-on-background mb-2">Tipe Angsuran</label>
                            <div class="flex items-center bg-white border border-outline-variant/60 rounded-xl px-1 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all duration-300">
                                <select id="tipe_angsuran" style="border: none !important; box-shadow: none !important; outline: none !important;" class="w-full px-4 py-4 bg-transparent text-on-background font-bold cursor-pointer focus:ring-0">
                                    <option value="flat" selected>Flat</option>
                                    <option value="anuitas">Anuitas</option>
                                    <option value="sliding">Sliding</option>
                                </select>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-4 bg-primary hover:bg-primary-dark text-white font-bold rounded-xl shadow-lg shadow-primary/30 transition-all duration-300 hover:-translate-y-1 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                <span>Hitung Angsuran</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Hasil Simulasi (Tabel) -->
                <div id="resultState" class="hidden space-y-8 animate-fade-in relative z-10">
                    <div class="text-center space-y-2">
                        <h2 class="text-2xl font-bold text-on-background">Hasil Perhitungan</h2>
                        <p class="text-on-surface-variant">Rincian estimasi jadwal angsuran Anda berdasarkan data yang diinput.</p>
                    </div>
                    
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm text-center">
                            <p class="text-xs font-bold text-on-surface-variant mb-2 tracking-wider">Total Pokok</p>
                            <p class="text-xl font-extrabold text-on-background" id="summaryPokok">Rp 0</p>
                        </div>
                        <div class="bg-white rounded-2xl p-5 border border-outline-variant/30 shadow-sm text-center">
                            <p class="text-xs font-bold text-on-surface-variant mb-2 tracking-wider">Total Bunga</p>
                            <p class="text-xl font-extrabold text-orange-600" id="summaryBunga">Rp 0</p>
                        </div>
                        <div class="bg-primary rounded-2xl p-5 shadow-lg shadow-primary/20 text-white text-center">
                            <p class="text-xs font-bold text-white/80 mb-2 tracking-wider">Total Pengembalian</p>
                            <p class="text-xl font-extrabold" id="summaryTotal">Rp 0</p>
                        </div>
                    </div>

                    <!-- Table Card -->
                    <div class="bg-white rounded-3xl border border-outline-variant/30 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden flex flex-col">
                        <div class="px-6 py-5 border-b border-outline-variant/30 bg-surface-container-lowest flex justify-between items-center">
                            <h3 class="font-bold text-on-background text-lg">Jadwal Angsuran</h3>
                            <span class="text-xs font-bold px-3 py-1.5 bg-primary/10 text-primary rounded-full tracking-wider" id="badgeSistem">Flat</span>
                        </div>
                        <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
                            <table class="w-full text-left border-collapse min-w-[700px]">
                                <thead class="sticky top-0 bg-surface-container-low/95 backdrop-blur-md text-on-surface-variant text-xs tracking-wider font-bold shadow-sm z-10">
                                    <tr>
                                        <th class="px-6 py-4">Bulan</th>
                                        <th class="px-6 py-4 text-right">Pokok</th>
                                        <th class="px-6 py-4 text-right">Bunga</th>
                                        <th class="px-6 py-4 text-right">Total Cicilan</th>
                                        <th class="px-6 py-4 text-right">Sisa Pinjaman</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody" class="divide-y divide-outline-variant/20 text-sm font-medium text-on-background">
                                    <!-- Data via JS -->
                                </tbody>
                                <tfoot class="bg-surface-container-lowest font-bold text-on-background sticky bottom-0 border-t border-outline-variant/40 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                                    <tr>
                                        <td class="px-6 py-5 text-center text-base">Total</td>
                                        <td class="px-6 py-5 text-right text-base" id="footPokok">Rp 0</td>
                                        <td class="px-6 py-5 text-right text-base text-orange-600" id="footBunga">Rp 0</td>
                                        <td class="px-6 py-5 text-right text-base text-primary-dark" id="footTotal">Rp 0</td>
                                        <td class="px-6 py-5 text-right">-</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </section>

    <!-- Script Kalkulator Simulasi Pinjaman -->
    <script>
        function formatCurrencyInput(input) {
            let value = input.value.replace(/\D/g, '');
            if (value === '') value = '0';
            input.value = new Intl.NumberFormat('id-ID').format(parseInt(value, 10));
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(number);
        }

        document.getElementById('simulasiForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let jumlahPinjaman = parseFloat(document.getElementById('jumlah_pinjaman').value.replace(/\./g, ''));
            let bulan = parseInt(document.getElementById('jangka_waktu').value);
            let bungaPerTahun = parseFloat(document.getElementById('suku_bunga').value);
            let tipeAngsuran = document.getElementById('tipe_angsuran').value;

            if (isNaN(jumlahPinjaman) || isNaN(bulan) || isNaN(bungaPerTahun) || jumlahPinjaman <= 0 || bulan <= 0) {
                alert("Mohon periksa kembali input Anda.");
                return;
            }

            let bungaPerBulan = (bungaPerTahun / 100) / 12;
            let sisaPinjaman = jumlahPinjaman;
            let totalBunga = 0;
            let totalPokok = 0;
            let tableHTML = '';

            let pokokTetap = jumlahPinjaman / bulan;
            let bungaTetap = jumlahPinjaman * bungaPerBulan;
            let anuitasPMT = (jumlahPinjaman * bungaPerBulan) / (1 - Math.pow(1 + bungaPerBulan, -bulan));

            for (let i = 1; i <= bulan; i++) {
                let angsuranPokok = 0;
                let angsuranBunga = 0;
                let totalCicilan = 0;

                if (tipeAngsuran === 'flat') {
                    angsuranPokok = pokokTetap;
                    angsuranBunga = bungaTetap;
                    totalCicilan = angsuranPokok + angsuranBunga;
                    sisaPinjaman -= angsuranPokok;
                } else if (tipeAngsuran === 'sliding') {
                    angsuranPokok = pokokTetap;
                    angsuranBunga = sisaPinjaman * bungaPerBulan;
                    totalCicilan = angsuranPokok + angsuranBunga;
                    sisaPinjaman -= angsuranPokok;
                } else if (tipeAngsuran === 'anuitas') {
                    angsuranBunga = sisaPinjaman * bungaPerBulan;
                    angsuranPokok = anuitasPMT - angsuranBunga;
                    totalCicilan = anuitasPMT;
                    sisaPinjaman -= angsuranPokok;
                }

                if (sisaPinjaman < 0.5) sisaPinjaman = 0;

                totalBunga += angsuranBunga;
                totalPokok += angsuranPokok;

                tableHTML += `
                    <tr class="hover:bg-surface-container-lowest/50 transition-colors">
                        <td class="px-6 py-4">${i}</td>
                        <td class="px-6 py-4 text-right">${formatRupiah(angsuranPokok)}</td>
                        <td class="px-6 py-4 text-right">${formatRupiah(angsuranBunga)}</td>
                        <td class="px-6 py-4 text-right font-bold text-primary-dark">${formatRupiah(totalCicilan)}</td>
                        <td class="px-6 py-4 text-right text-on-surface-variant">${formatRupiah(sisaPinjaman)}</td>
                    </tr>
                `;
            }

            document.getElementById('resultState').classList.remove('hidden');
            
            document.getElementById('badgeSistem').innerText = tipeAngsuran.charAt(0).toUpperCase() + tipeAngsuran.slice(1);

            document.getElementById('summaryPokok').innerText = formatRupiah(totalPokok);
            document.getElementById('summaryBunga').innerText = formatRupiah(totalBunga);
            document.getElementById('summaryTotal').innerText = formatRupiah(totalPokok + totalBunga);

            document.getElementById('tableBody').innerHTML = tableHTML;
            document.getElementById('footPokok').innerText = formatRupiah(totalPokok);
            document.getElementById('footBunga').innerText = formatRupiah(totalBunga);
            document.getElementById('footTotal').innerText = formatRupiah(totalPokok + totalBunga);
        });

        window.addEventListener('DOMContentLoaded', () => {
            formatCurrencyInput(document.getElementById('jumlah_pinjaman'));
        });
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-layout.app>
