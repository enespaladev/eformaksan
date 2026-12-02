<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gizlilik Politikası</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-6">
            <h1 class="text-2xl font-bold">Gizlilik Ve Çerez Politikası</h1>
        </div>
    </header>

    <main>
        <div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-4 py-5 sm:p-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-8">Gizlilik Politikası</h1>
                    <p class="text-gray-600 mb-8">Son Güncelleme: 04.02.2025</p>
                    @foreach ($sections as $index => $item)
                    <div class="mb-4">
                        <button onclick="toggleContent({{ $index }})" class="flex justify-between items-center w-full text-left text-lg font-medium text-gray-900 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ $item['title'] }}
                            <svg id="icon-{{ $index }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                        <div id="content-{{ $index }}" class="mt-2 px-4 py-3 text-gray-600">
                            {!! $item['content'] !!}
                        </div>    
                    </div>
                    @endforeach                        
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-200 mt-8">
        <div class="container mx-auto px-4 py-6 text-center">
            <p>&copy; {{ date('Y') }} Efor Kuruyemiş Makinaları İmalat San. Ve Tic. Ltd. Şti. Tüm hakları saklıdır.</p>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('[id^="content-"]').forEach(content => content.classList.add("hidden"));
            document.querySelectorAll('[id^="icon-"]').forEach(icon => icon.classList.remove("rotate-180"));
        });

        function toggleContent(index) {
            const content = document.getElementById(`content-${index}`);
            const icon = document.getElementById(`icon-${index}`);
            content.classList.toggle("hidden");
            icon.classList.toggle("rotate-180");
        }
    </script>
</body>
</html>
