<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Master Of Components</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <aside>
        <x-sidebar />
    </aside>
    <main class="md:w-[calc(100%-16rem)] md:ml-64 px-5 pl-8 py-3 transition-all duration-300 ease-in-out">
        <x-header title="Header Components" subtitle="Lorem ipsum dolor sit amet consectetur adipisicing elit" />
        <div class="flex items-start w-full mt-5 gap-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-xl">
                <!-- Card 1: Dokter (TETAP GRADIEN) -->
                <div
                    class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-5 text-white shadow-emerald-200/40 rounded-[22px] rounded-tr-[40px] rounded-bl-[30px] transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div
                            class="bg-white/20 backdrop-blur-sm p-2 text-emerald-100 rounded-xl border border-emerald-200">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" class="size-5"
                                aria-hidden="true">
                                <path fill="currentColor"
                                    d="M216,40H40A16,16,0,0,0,24,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40ZM96,128a8,8,0,0,1-8,8H72v16a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16H56V104a8,8,0,0,1,16,0v16h16A8,8,0,0,1,96,128Zm112-8H152a8,8,0,0,0,0,16h56Zm0,32H152a8,8,0,0,0,0,16h32v16a8,8,0,0,0,16,0V168Z" />
                            </svg>
                        </div>
                        <a href="#" aria-label="Tambah dokter baru"
                            class="bg-white rounded-xl p-2 text-gray-600 border border-gray-200 transition-colors duration-200 hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:ring-offset-2 focus:ring-offset-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </a>
                    </div>
                    <h2 class="text-3xl font-bold tracking-tight tabular-nums">20</h2>
                    <p class="text-sm text-emerald-100 mt-1">Dokter aktif bulan ini</p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="size-4 text-emerald-200" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-xs text-emerald-100">↑ 2 dari bulan lalu</span>
                    </div>
                </div>

                <!-- Card 2: Pasien (LATAR PUTIH) -->
                <div
                    class="bg-white p-5 text-gray-800 rounded-[22px] rounded-tr-[40px] rounded-bl-[30px] transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl hover:shadow-gray-400/20 border border-gray-100">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="bg-blue-100 p-2 text-blue-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-5" aria-hidden="true">
                                <path
                                    d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.062-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-.678-2.773.75.75 0 0 0-.956.496c-.563 1.12-.987 1.923-1.262 2.378a.75.75 0 0 0 .42.96Z" />
                            </svg>
                        </div>
                        <a href="#" aria-label="Tambah pasien baru"
                            class="bg-gray-100 rounded-xl p-2 text-gray-600 border border-gray-200 transition-colors duration-200 hover:bg-blue-50 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 focus:ring-offset-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </a>
                    </div>
                    <h2 class="text-3xl font-bold tracking-tight tabular-nums text-gray-900">142</h2>
                    <p class="text-sm text-gray-600 mt-1">Pasien terdaftar</p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="size-4 text-blue-500" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-xs text-blue-600">↑ 12 dari bulan lalu</span>
                    </div>
                </div>

                <!-- Card 3: Janji Temu (LATAR PUTIH) -->
                <div
                    class="bg-white p-5 text-gray-800 hover:shadow-2xl hover:shadow-gray-400/20 rounded-[22px] rounded-tr-[40px] rounded-bl-[30px] transition-all duration-300 hover:scale-[1.02] border border-gray-100">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="bg-amber-100 p-2 text-amber-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-5" aria-hidden="true">
                                <path
                                    d="M12.75 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM7.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM8.25 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM9.75 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM10.5 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM12.75 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM14.25 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                <path fill-rule="evenodd"
                                    d="M9 3.75A2.25 2.25 0 0 0 6.75 6v12a2.25 2.25 0 0 0 2.25 2.25h6a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 15 3.75H9Zm3 15.75a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <a href="#" aria-label="Buat janji temu baru"
                            class="bg-gray-100 rounded-xl p-2 text-gray-600 border border-gray-200 transition-colors duration-200 hover:bg-amber-50 hover:text-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 focus:ring-offset-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </a>
                    </div>
                    <h2 class="text-3xl font-bold tracking-tight tabular-nums text-gray-900">32</h2>
                    <p class="text-sm text-gray-600 mt-1">Janji temu hari ini</p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="size-4 text-amber-500" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M14.707 10.293a1 1 0 0 0-1.414 0L10 13.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4a1 1 0 0 0 0-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-xs text-amber-600">↓ 3 dari kemarin</span>
                    </div>
                </div>

                <!-- Card 4: Pendapatan (LATAR PUTIH) -->
                <div
                    class="bg-white p-5 text-gray-800 hover:shadow-2xl hover:shadow-gray-400/20 rounded-[22px] rounded-tr-[40px] rounded-bl-[30px] transition-all duration-300 hover:scale-[1.02] border border-gray-100">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="bg-violet-100 p-2 text-violet-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-5" aria-hidden="true">
                                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                <path fill-rule="evenodd"
                                    d="M17.336 8.553C18.15 9.036 19.5 10.08 19.5 12c0 1.92-1.35 2.964-2.164 3.447a3.536 3.536 0 0 1-3.336 0C13.19 14.964 12 14.015 12 12c0-.985 1.19-1.934 2.004-2.417a3.536 3.536 0 0 1 3.332 0ZM11.994 2.25a3.536 3.536 0 0 1 3.332 0C16.14 2.733 17.25 3.665 17.25 5.5c0 1.92-1.35 2.964-2.164 3.447a3.536 3.536 0 0 1-3.336 0C10.936 8.464 9.75 7.532 9.75 5.5c0-1.835 1.11-2.767 1.924-3.25a3.536 3.536 0 0 1 3.32 0ZM9.75 12c0 1.966 1.19 2.915 2.004 3.398.814.483 1.346.553 1.666.553.32 0 .852-.07 1.666-.553C15.9 14.915 17.09 13.966 17.09 12c0-1.966-1.19-2.915-2.004-3.398C14.272 8.119 13.74 8.05 13.42 8.05c-.32 0-.852.07-1.666.553C10.94 9.085 9.75 10.034 9.75 12Zm-7.5 0c0 1.966 1.19 2.915 2.004 3.398.814.483 1.346.553 1.666.553.32 0 .852-.07 1.666-.553C9.4 14.915 10.59 13.966 10.59 12c0-1.966-1.19-2.915-2.004-3.398C7.772 8.119 7.24 8.05 6.92 8.05c-.32 0-.852.07-1.666.553C4.44 9.085 3.25 10.034 3.25 12Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <a href="#" aria-label="Lihat laporan keuangan"
                            class="bg-gray-100 rounded-xl p-2 text-gray-600 border border-gray-200 transition-colors duration-200 hover:bg-violet-50 hover:text-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-300 focus:ring-offset-2 focus:ring-offset-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6h16.5" />
                            </svg>
                        </a>
                    </div>
                    <h2 class="text-3xl font-bold tracking-tight tabular-nums text-gray-900">Rp12.4jt</h2>
                    <p class="text-sm text-gray-600 mt-1">Pendapatan bulan ini</p>
                    <div class="flex items-center gap-1 mt-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="size-4 text-violet-500" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-xs text-violet-600">↑ Rp1.2jt dari bulan lalu</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col cardElevated rounded-xl w-full mx-auto">
                <!-- Header Card -->
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-medium text-gray-800">Form Design Template</h2>
                </div>

                <!-- Form Content -->
                <div class="p-6">
                    <div class="mb-5">
                        <div class="flex flex-col gap-1.5">
                            <label for="nama" class="text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <p class="text-xs text-gray-500">Masukkan nama lengkap sesuai KTP</p>

                            <div class="relative mt-1">
                                <!-- Icon container (left) -->
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="size-5 text-gray-400">
                                        <path fill-rule="evenodd"
                                            d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z"
                                            clip-rule="evenodd" />
                                        <path
                                            d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                                    </svg>
                                </div>

                                <!-- Input field -->
                                <input type="text" id="nama" name="nama"
                                    class="w-full pl-11 pr-4 py-2.5 text-gray-800 bg-white border border-gray-100 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-opacity-40 focus:border-emerald-500 placeholder:text-gray-400"
                                    placeholder="Contoh: Ahmad Fauzi" autocomplete="name" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="sidebar-overlay"
        class="fixed inset-0 z-40 bg-gray-900/40 backdrop-blur-[2px] hidden transition-opacity duration-300 opacity-0 md:hidden">
    </div>

    <button id="sidebar-toggle-btn"
        class="fixed top-4 left-4 z-40 p-2.5 bg-white text-gray-700 rounded-xl shadow-lg shadow-gray-200/50 border border-gray-100 hover:text-emerald-600 transition-colors md:hidden">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar-container');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleBtn = document.getElementById('sidebar-toggle-btn');
        const closeBtn = document.getElementById('sidebar-close-btn');
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

        function toggleMobileSidebar(show) {
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }

        toggleBtn.addEventListener('click', () => toggleMobileSidebar(true));
        closeBtn.addEventListener('click', () => toggleMobileSidebar(false));
        overlay.addEventListener('click', () => toggleMobileSidebar(false));

        dropdownToggles.forEach(toggle => {
            const targetId = toggle.getAttribute('aria-controls');
            const content = document.getElementById(targetId);
            const arrow = toggle.querySelector('svg:last-child');

            // Cek child aktif saat load
            if (content.querySelector('a[href="' + window.location.href + '"]')) {
                content.classList.remove('grid-rows-[0fr]', 'opacity-0');
                content.classList.add('grid-rows-[1fr]', 'opacity-100');
                toggle.setAttribute('aria-expanded', 'true');
                toggle.classList.add('text-emerald-700', 'bg-gray-50');
                arrow.classList.add('rotate-180');
            }

            toggle.addEventListener('click', function() {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';

                // Animasi Icon
                arrow.classList.toggle('rotate-180');
                this.classList.toggle('text-emerald-700');
                this.classList.toggle('bg-gray-50');

                if (!isExpanded) {
                    // Open: Fade In & Slide Down
                    content.classList.remove('grid-rows-[0fr]', 'opacity-0');
                    content.classList.add('grid-rows-[1fr]', 'opacity-100');
                    this.setAttribute('aria-expanded', 'true');
                } else {
                    // Close: Fade Out & Slide Up
                    content.classList.remove('grid-rows-[1fr]', 'opacity-100');
                    content.classList.add('grid-rows-[0fr]', 'opacity-0');
                    this.setAttribute('aria-expanded', 'false');
                }
            });
        });
    });
</script>

</html>
