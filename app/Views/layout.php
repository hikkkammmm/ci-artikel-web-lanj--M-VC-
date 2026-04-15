<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> | MyBlog</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 flex flex-col min-h-screen">

<header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
    <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-xl">B</span>
                </div>
                <span class="font-bold text-xl tracking-tight text-slate-800">Blog<span class="text-indigo-600">App</span></span>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="/artikel" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Home</a>
                <a href="/artikel/tentang" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Tentang</a>
                <a href="/artikel/tambah" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-full hover:bg-indigo-700 shadow-md shadow-indigo-200 transition active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tulis Artikel
                </a>
            </div>

            <div class="md:hidden">
                <button class="p-2 text-slate-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>
</header>

<main class="flex-grow">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="animate-fade-in">
            <?= $this->renderSection('content'); ?>
        </div>
    </div>
</main>

<footer class="bg-white border-t border-slate-200 mt-12">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-500 text-sm">
                &copy; <?= date('Y'); ?> BlogApp.
            </p>
            <div class="flex space-x-6">
                <a href="#" class="text-slate-400 hover:text-indigo-500 transition text-sm">Privacy Policy</a>
                <a href="#" class="text-slate-400 hover:text-indigo-500 transition text-sm">Contact</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>