<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<div class="max-w-4xl mx-auto">
    <nav class="mb-8">
        <a href="/artikel" class="group inline-flex items-center text-sm font-semibold text-slate-500 hover:text-indigo-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Beranda
        </a>
    </nav>

    <article class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        
        <header class="p-8 md:p-12 border-b border-slate-50 bg-slate-50/50">
            <div class="flex items-center gap-3 mb-4">
                <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                    Insight
                </span>
                <span class="text-slate-400 text-sm italic">
                    Diterbitkan pada <?= date('d M Y'); ?>
                </span>
            </div>
            
            <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight">
                <?= $artikel['judul']; ?>
            </h1>
        </header>

        <div class="p-8 md:p-12">
            <div class="prose prose-slate prose-lg max-w-none text-slate-700 leading-loose">
                <?= nl2br($artikel['isi']); ?>
            </div>
        </div>

        <footer class="p-8 md:p-12 bg-slate-50 border-t border-slate-100">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-xl shadow-inner">
                    A
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-800">Admin BlogApp</p>
                    <p class="text-xs text-slate-500">Penulis Konten & Tech Enthusiast</p>
                </div>
            </div>
        </footer>
    </article>

    <div class="mt-12 flex justify-between items-center py-6 border-t border-slate-200">
        <p class="text-slate-400 text-sm italic">Terima kasih telah membaca!</p>
        <div class="flex gap-4">
            <button class="p-2 rounded-full hover:bg-slate-100 text-slate-400 hover:text-blue-500 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
            </button>
            <button class="p-2 rounded-full hover:bg-slate-100 text-slate-400 hover:text-indigo-600 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            </button>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>