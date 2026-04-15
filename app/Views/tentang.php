<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<div class="max-w-4xl mx-auto">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">
            Tentang <span class="text-indigo-600">BlogApp</span>
        </h1>
        <p class="text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Platform sederhana namun bertenaga yang dirancang untuk berbagi pemikiran, ide, dan dokumentasi teknis dengan pengalaman pengguna yang mulus.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8 mb-16">
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition text-center">
            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 mb-2">CodeIgniter 4</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Framework PHP yang cepat dan ringan dengan arsitektur MVC yang solid.</p>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition text-center">
            <div class="w-12 h-12 bg-sky-100 text-sky-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 mb-2">Tailwind CSS</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Desain modern dan responsif menggunakan utility-first CSS framework.</p>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition text-center">
            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 mb-2">Secure MVC</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Pemisahan logika bisnis dan tampilan untuk kode yang lebih bersih dan aman.</p>
        </div>
    </div>

    <div class="bg-indigo-600 rounded-3xl p-8 md:p-12 text-center text-white shadow-xl shadow-indigo-200">
        <h2 class="text-2xl font-bold mb-4">Misi Kami</h2>
        <p class="text-indigo-100 leading-loose mb-8 italic">
            "Menyediakan wadah menulis yang minimalis namun elegan, agar setiap penulis bisa fokus pada apa yang paling penting: Konten mereka."
        </p>
        <div class="flex justify-center gap-4">
            <a href="/artikel" class="bg-white text-indigo-600 px-6 py-2 rounded-full font-bold hover:bg-indigo-50 transition shadow-md">Jelajahi Artikel</a>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>