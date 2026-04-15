<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
    <div>
        <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight mb-2">Artikel Terbaru</h1>
        <p class="text-slate-500 text-lg">Temukan insight dan pengetahuan terbaru untuk perjalanan belajarmu</p>
    </div>
    
    <div class="relative w-full md:w-80 group">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-slate-400 group-focus-within:text-indigo-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <input 
            type="text" 
            id="search"
            placeholder="Cari artikel..."
            class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all"
        />
    </div>
</div>

<div id="list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 transition-all duration-300">

    <?php if(!empty($artikel)): ?>
        <?php foreach ($artikel as $a): ?>
            <article class="card group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full overflow-hidden">
                
                <div class="h-48 w-full bg-slate-200 overflow-hidden relative">
                    <img src="<?= $a['gambar']; ?>" alt="<?= $a['judul']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="bg-indigo-600 text-white text-[10px] uppercase tracking-widest font-bold px-3 py-1 rounded-full shadow-lg">
                            <?= $a['kategori']; ?>
                        </span>
                    </div>
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-indigo-600 transition">
                        <?= $a['judul']; ?>
                    </h2>

                    <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                        <?= substr($a['isi'], 0, 100); ?>...
                    </p>

                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-50">
                        <span class="text-xs text-slate-400 font-medium italic">5 Menit baca</span>
                        <a 
                            href="/artikel/detail/<?= $a['id']; ?>" 
                            class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800 transition group/link"
                        >
                            Baca Detail 
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 transform group-hover/link:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<div id="no-results" class="hidden py-20 text-center">
    <div class="inline-flex items-center justify-center w-20 h-20 bg-slate-100 rounded-full mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </div>
    <h3 class="text-lg font-bold text-slate-800">Artikel tidak ditemukan</h3>
    <p class="text-slate-500">Coba gunakan kata kunci lain.</p>
</div>

<script>
document.getElementById('search').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    const cards = document.querySelectorAll('.card');
    const noResults = document.getElementById('no-results');
    let hasMatch = false;

    cards.forEach(card => {
        const text = card.innerText.toLowerCase();
        if (text.includes(keyword)) {
            card.classList.remove('hidden');
            hasMatch = true;
        } else {
            card.classList.add('hidden');
        }
    });

    // Toggle Empty State
    if (hasMatch) {
        noResults.classList.add('hidden');
    } else {
        noResults.classList.remove('hidden');
    }
});
</script>

<?= $this->endSection(); ?>