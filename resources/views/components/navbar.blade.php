@props(['primaryMenu' => null, 'siteSettings' => []])

<nav x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 glass-nav border-b border-slate-200/80 transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo & Name -->
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-brand-500 rounded-lg p-1">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-brand-700 via-brand-600 to-brand-500 flex items-center justify-center text-white shadow-md shadow-brand-600/30 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-black tracking-tight text-slate-900 leading-none group-hover:text-brand-600 transition-colors">
                            {{ $siteSettings['org_name'] ?? config('app.name', 'EduVista CMS') }}
                        </span>
                        <span class="text-xs font-semibold text-slate-500 tracking-wider uppercase mt-1">
                            {{ $siteSettings['org_tagline'] ?? 'Educational Institution Portal' }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Desktop Dynamic Menu -->
            <div class="hidden lg:flex items-center space-x-1">
                @if(isset($primaryMenu) && $primaryMenu && $primaryMenu->items->isNotEmpty())
                    @foreach($primaryMenu->items as $item)
                        @if($item->children->isNotEmpty())
                            <div x-data="{ open: false }" @click.away="open = false" class="relative">
                                <button @click="open = !open" type="button" class="px-3.5 py-2 text-sm font-semibold text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors inline-flex items-center gap-1">
                                    <span>{{ $item->label }}</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-cloak class="absolute left-0 mt-2 w-48 rounded-xl bg-white shadow-xl border border-slate-100 py-2 z-50">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->destination_url }}" target="{{ $child->target }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-600">
                                            {{ $child->label }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            @php
                                $isActive = request()->is(trim($item->url, '/') . '*');
                                if ($item->url === '/' || $item->url === '') {
                                    $isActive = request()->is('/');
                                }
                            @endphp
                            <a href="{{ $item->destination_url }}" target="{{ $item->target }}" class="px-3.5 py-2 text-sm font-semibold {{ $isActive ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">
                                {{ $item->label }}
                            </a>
                        @endif
                    @endforeach
                @else
                    <a href="{{ url('/') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('/') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Beranda</a>
                    <a href="{{ url('/about') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('about*') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Tentang Kami</a>
                    <a href="{{ url('/institutions') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('institutions*') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Unit Pendidikan</a>
                    <a href="{{ url('/news') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('news*') || request()->is('articles*') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Berita & Info</a>
                    <a href="{{ url('/gallery') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('gallery*') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Galeri</a>
                    <a href="{{ url('/documents') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('documents*') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Dokumen</a>
                    <a href="{{ url('/contact') }}" class="px-3.5 py-2 text-sm font-semibold {{ request()->is('contact*') ? 'text-brand-600 bg-brand-50/80 rounded-lg' : 'text-slate-700 hover:text-brand-600 hover:bg-slate-50 rounded-lg transition-colors' }}">Kontak</a>
                @endif
            </div>

            <!-- Header Actions -->
            <div class="hidden lg:flex items-center gap-3">
                <a href="{{ url('/admin') }}" class="px-3.5 py-2 text-xs font-semibold uppercase tracking-wider text-slate-600 hover:text-slate-900 transition-colors">
                    Admin Panel
                </a>
                <x-button href="{{ url('/admissions') }}" variant="accent" size="sm" class="shadow-md">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>PMB / Pendaftaran</span>
                </x-button>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center lg:hidden gap-2">
                <x-button href="{{ url('/admissions') }}" variant="accent" size="sm" class="py-1.5 px-3 text-xs">
                    PMB
                </x-button>
                <button 
                    @click="mobileMenuOpen = !mobileMenuOpen" 
                    type="button" 
                    class="inline-flex items-center justify-center p-2.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500" 
                    aria-controls="mobile-menu" 
                    :aria-expanded="mobileMenuOpen"
                >
                    <span class="sr-only">Buka menu</span>
                    <!-- Icon open -->
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Icon close -->
                    <svg x-show="mobileMenuOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div 
        x-show="mobileMenuOpen" 
        x-cloak 
        x-transition:enter="transition ease-out duration-200" 
        x-transition:enter-start="opacity-0 -translate-y-2" 
        x-transition:enter-end="opacity-100 translate-y-0" 
        x-transition:leave="transition ease-in duration-150" 
        x-transition:leave-start="opacity-100 translate-y-0" 
        x-transition:leave-end="opacity-0 -translate-y-2" 
        class="lg:hidden border-b border-slate-200 bg-white/95 backdrop-blur-md px-4 pt-2 pb-6 space-y-1.5 shadow-lg"
        id="mobile-menu"
    >
        @if(isset($primaryMenu) && $primaryMenu && $primaryMenu->items->isNotEmpty())
            @foreach($primaryMenu->items as $item)
                <a href="{{ $item->destination_url }}" target="{{ $item->target }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">
                    {{ $item->label }}
                </a>
            @endforeach
        @else
            <a href="{{ url('/') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="{{ url('/about') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Tentang Kami</a>
            <a href="{{ url('/institutions') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Unit Pendidikan</a>
            <a href="{{ url('/news') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Berita & Informasi</a>
            <a href="{{ url('/gallery') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Galeri Kegiatan</a>
            <a href="{{ url('/documents') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Dokumen</a>
            <a href="{{ url('/contact') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-50">Kontak Kami</a>
        @endif

        <div class="pt-4 border-t border-slate-100 flex flex-col gap-2">
            <x-button href="{{ url('/admissions') }}" variant="accent" size="md" class="w-full justify-center">
                Pendaftaran Siswa Baru (PMB)
            </x-button>
            <a href="{{ url('/admin') }}" class="block text-center py-2 text-sm font-semibold text-slate-500 hover:text-slate-800">
                Masuk ke Admin Panel
            </a>
        </div>
    </div>
</nav>
