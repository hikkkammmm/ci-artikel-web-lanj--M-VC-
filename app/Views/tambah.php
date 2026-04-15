<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-extrabold text-slate-800">Buat Artikel Baru</h1>
        <p class="text-slate-500 mt-2">Bagikan ide dan inspirasimu kepada dunia ✨</p>
    </div>

    <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-indigo-600"></div>

        <form action="/artikel/simpan" method="POST" class="space-y-6">
            <?= csrf_field(); ?> <div>
                <label for="judul" class="block text-sm font-bold text-slate-700 mb-2 ml-1">
                    Judul Artikel
                </label>
                <input 
                    type="text" 
                    id="judul"
                    name="judul"
                    placeholder="Contoh: Belajar Tailwind CSS dalam 10 Menit"
                    required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white outline-none transition-all placeholder:text-slate-400"
                >
            </div>

            <div>
                <label for="isi" class="block text-sm font-bold text-slate-700 mb-2 ml-1">
                    Isi Konten
                </label>
                <textarea 
                    id="isi"
                    name="isi"
                    rows="8" 
                    placeholder="Tuliskan cerita lengkapmu di sini..."
                    required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white outline-none transition-all placeholder:text-slate-400"
                ></textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
                <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Publikasi
                </button>
                
                <a href="/artikel" class="w-full sm:w-auto px-8 py-3 bg-white text-slate-500 font-semibold rounded-xl border border-slate-200 hover:bg-slate-50 transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <div class="mt-8 flex items-center justify-center gap-2 text-slate-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-xs uppercase tracking-widest font-medium">Data akan tersimpan secara permanen</p>
    </div>
</div>

<?= $this->endSection(); ?>