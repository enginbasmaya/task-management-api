<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Documentation - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Typography Plugin -->
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>

    <script>
        tailwind.config = {
            darkMode: 'media',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .prose pre { background-color: #1a202c !important; color: #e2e8f0 !important; }
        .prose code { color: #f53003 !important; background-color: rgba(245, 48, 3, 0.1); padding: 0.2rem 0.4rem; border-radius: 0.25rem; }
        .prose pre code { color: inherit !important; background-color: transparent !important; padding: 0; }
    </style>
</head>
<body class="antialiased bg-gray-50 dark:bg-zinc-950 text-gray-900 dark:text-gray-100 min-h-screen">
    
    <div class="max-w-4xl mx-auto px-6 py-12 lg:py-20">
        <!-- Logo / Header -->
        <div class="flex items-center justify-between mb-12 border-b border-gray-200 dark:border-zinc-800 pb-8">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center shadow-lg shadow-red-600/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Task Management API</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest font-semibold">Documentation v1.0</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#api-endpoints" class="text-sm font-medium text-gray-500 hover:text-red-600 transition-colors">API Endpoints</a>
                <span class="text-gray-300 dark:text-zinc-700">|</span>
                <a href="https://github.com/enginbasmaya" target="_blank" class="text-sm border border-gray-200 dark:border-zinc-800 px-4 py-2 rounded-full hover:bg-white dark:hover:bg-zinc-900 transition-all font-medium">GitHub</a>
            </div>
        </div>

        <!-- Documentation Content -->
        <article class="prose prose-slate dark:prose-invert max-w-none 
            prose-headings:font-bold prose-h1:text-4xl prose-h2:text-2xl prose-h2:border-b prose-h2:border-gray-100 dark:prose-h2:border-zinc-900 prose-h2:pb-2 prose-h2:mt-12
            prose-a:text-red-600 prose-a:no-underline hover:prose-a:underline
            prose-table:border prose-table:rounded-xl prose-th:bg-gray-50 dark:prose-th:bg-zinc-900 prose-td:px-4 prose-th:px-4 prose-td:py-3
            ">
            {!! Str::markdown($markdown) !!}
        </article>

        <!-- Footer -->
        <footer class="mt-20 pt-8 border-t border-gray-200 dark:border-zinc-800 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} Project developed for the Task Management API. All rights reserved.</p>
        </footer>
    </div>

</body>
</html>
