<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 font-sans" x-data="{ sidebarOpen: false }">

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 border-r border-gray-800 transform transition-transform duration-300 flex flex-col"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
        
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-gray-800">
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-lg gradient-gold flex items-center justify-center">
                    <i class="fas fa-home text-white text-sm"></i>
                </div>
                <span class="font-playfair text-lg font-bold text-white">Rumah <span class="text-gold">Impian</span></span>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-5 overflow-y-auto">
            <p class="text-gray-500 text-xs font-semibold uppercase tracking-widest mb-3 px-2">Menu Utama</p>
            
            @php
            $isSuperAdmin = auth()->user()->isSuperAdmin();
            $navItems = [
                ['route' => 'admin.dashboard', 'icon' => 'fa-chart-pie', 'label' => 'Dashboard'],
                ['route' => 'admin.properties.index', 'icon' => 'fa-building', 'label' => 'Properti'],
            ];
            if ($isSuperAdmin) {
                $navItems[] = ['route' => 'admin.categories.index', 'icon' => 'fa-tags', 'label' => 'Kategori'];
                $navItems[] = ['route' => 'admin.testimonials.index', 'icon' => 'fa-star', 'label' => 'Testimoni'];
                $navItems[] = ['route' => 'admin.users.index', 'icon' => 'fa-users', 'label' => 'Pengguna'];
            }
            $navItems[] = ['route' => 'admin.contacts.index', 'icon' => 'fa-envelope', 'label' => 'Pesan Masuk'];
            @endphp

            @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-medium text-sm transition-all
               {{ request()->routeIs($item['route']) ? 'bg-gold/15 text-gold' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="fas {{ $item['icon'] }} w-5 text-center {{ request()->routeIs($item['route']) ? 'text-gold' : '' }}"></i>
                {{ $item['label'] }}
                @if($item['route'] === 'admin.contacts.index')
                    @php $unread = App\Models\Contact::where('status','unread')->count(); @endphp
                    @if($unread > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $unread }}</span>
                    @endif
                @endif
            </a>
            @endforeach

            <div class="border-t border-gray-800 mt-4 pt-4">
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-widest mb-3 px-2">Lainnya</p>
                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 font-medium text-sm text-gray-400 hover:bg-gray-800 hover:text-white transition-all">
                    <i class="fas fa-external-link-alt w-5 text-center"></i> Lihat Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i> Keluar
                    </button>
                </form>
            </div>
        </nav>

        <!-- User Info -->
        <div class="p-4 border-t border-gray-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-gold to-yellow-300 flex items-center justify-center text-white font-bold text-sm">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-white text-sm truncate">{{ auth()->user()->name }}</p>
                    <p class="text-gray-400 text-xs">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    <!-- Confirm Modal -->
    <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 py-6 bg-black/40">
        <div class="max-w-sm w-full bg-gray-900 border border-gray-800 rounded-3xl shadow-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-800">
                <h2 class="text-base font-semibold text-white" id="confirm-modal-title">Konfirmasi</h2>
            </div>
            <div class="px-5 py-4">
                <p class="text-gray-300 text-sm" id="confirm-modal-message">Apakah Anda yakin ingin melanjutkan?</p>
            </div>
            <div class="px-5 pb-5 pt-2 flex items-center justify-end gap-3">
                <button id="confirm-modal-cancel" type="button" class="px-4 py-2 rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">Batal</button>
                <button id="confirm-modal-yes" type="button" class="px-4 py-2 rounded-xl bg-gold text-black font-semibold hover:bg-yellow-400 transition">Ya, hapus</button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="h-16 bg-gray-900 border-b border-gray-800 flex items-center justify-between px-4 md:px-6 sticky top-0 z-30">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-400 hover:text-white p-2 rounded-lg">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="font-semibold text-white text-lg">{{ $title ?? 'Dashboard' }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.contacts.index') }}" class="relative p-2 text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-bell"></i>
                    @php $unread = App\Models\Contact::where('status','unread')->count(); @endphp
                    @if($unread > 0)
                    <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">{{ $unread }}</span>
                    @endif
                </a>
                <div class="w-px h-5 bg-gray-700"></div>
                <span class="text-gray-400 text-sm hidden sm:block">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 md:p-6">
            <!-- Flash Messages -->
            @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-5 flex items-center gap-2" x-data x-init="setTimeout(() => $el.remove(), 5000)">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl mb-5 flex items-center gap-2" x-data x-init="setTimeout(() => $el.remove(), 5000)">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var confirmModal = document.getElementById('confirm-modal');
            var confirmTitle = document.getElementById('confirm-modal-title');
            var confirmMessage = document.getElementById('confirm-modal-message');
            var confirmYes = document.getElementById('confirm-modal-yes');
            var confirmCancel = document.getElementById('confirm-modal-cancel');
            var activeForm = null;

            function closeModal() {
                confirmModal.classList.add('hidden');
                activeForm = null;
            }

            function openModal(message, title, form) {
                confirmTitle.textContent = title || 'Konfirmasi';
                confirmMessage.textContent = message || 'Apakah Anda yakin ingin melanjutkan?';
                activeForm = form;
                confirmModal.classList.remove('hidden');
            }

            document.querySelectorAll('form[data-confirm]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    var message = form.getAttribute('data-confirm');
                    var title = form.getAttribute('data-confirm-title') || 'Konfirmasi';
                    openModal(message, title, form);
                });
            });

            confirmYes.addEventListener('click', function () {
                if (activeForm) {
                    activeForm.submit();
                }
            });

            confirmCancel.addEventListener('click', closeModal);
            confirmModal.addEventListener('click', function (event) {
                if (event.target === confirmModal) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>
