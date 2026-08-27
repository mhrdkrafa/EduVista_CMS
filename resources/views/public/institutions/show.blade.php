<x-layouts.public :title="$institution->name . ' — Profil & Program Pendidikan'" :description="$institution->short_description ?? 'Profil lengkap dan fasilitas unit pendidikan.'">
    <!-- Header Banner -->
    <div class="bg-gradient-to-br from-slate-900 via-brand-950 to-slate-900 text-white py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-center gap-2 text-xs font-semibold text-brand-300 uppercase tracking-wider">
                <a href="{{ route('institutions.index') }}" class="hover:underline">Unit Pendidikan</a>
                <span>/</span>
                <span>{{ $institution->type }}</span>
            </div>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white">
                        {{ $institution->name }}
                    </h1>
                    @if($institution->principal_name)
                        <p class="text-slate-300 text-base">
                            Kepala Sekolah: <strong class="text-white">{{ $institution->principal_name }}</strong>
                        </p>
                    @endif
                </div>

                <x-button href="{{ url('/admissions') }}" variant="accent" size="lg" class="self-start md:self-auto shadow-xl">
                    Daftar ke Unit Ini
                </x-button>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Left: Content & Description -->
                <div class="lg:col-span-8 space-y-12">
                    <!-- Quick Stats Bar -->
                    <div class="grid grid-cols-3 gap-4 p-6 rounded-2xl bg-slate-50 border border-slate-200/80 text-center">
                        <div>
                            <span class="text-2xl sm:text-3xl font-black text-brand-600">{{ $institution->student_count }}</span>
                            <p class="text-xs text-slate-500 font-semibold uppercase mt-1">Siswa Aktif</p>
                        </div>
                        <div>
                            <span class="text-2xl sm:text-3xl font-black text-accent-600">{{ $institution->teacher_count }}</span>
                            <p class="text-xs text-slate-500 font-semibold uppercase mt-1">Tenaga Pendidik</p>
                        </div>
                        <div>
                            <span class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $institution->staff_count }}</span>
                            <p class="text-xs text-slate-500 font-semibold uppercase mt-1">Staf & Karyawan</p>
                        </div>
                    </div>

                    <!-- Rich Profile Description -->
                    <div class="space-y-4">
                        <h2 class="text-2xl font-bold text-slate-900">Profil & Keunggulan</h2>
                        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed">
                            {!! $institution->description ?? '<p>' . e($institution->short_description) . '</p>' !!}
                        </div>
                    </div>

                    <!-- Related News -->
                    @if($relatedPosts->isNotEmpty())
                        <div class="space-y-6 pt-6 border-t border-slate-100">
                            <h3 class="text-xl font-bold text-slate-900">Kabar Terbaru dari {{ $institution->name }}</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                @foreach($relatedPosts as $post)
                                    <div class="p-5 rounded-2xl border border-slate-200 bg-white space-y-2 hover:shadow-md transition">
                                        <span class="text-xs text-slate-400">{{ $post->published_at?->format('d M Y') }}</span>
                                        <h4 class="font-bold text-slate-900 text-base line-clamp-2 hover:text-brand-600">
                                            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                                        </h4>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Sidebar Information -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                        <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-3">Informasi Kontak Unit</h3>
                        <div class="space-y-3 text-sm text-slate-600">
                            <p><strong>Alamat:</strong><br>{{ $institution->address }}</p>
                            <p><strong>Telepon:</strong><br>{{ $institution->phone ?? '-' }}</p>
                            <p><strong>Email:</strong><br>{{ $institution->email ?? '-' }}</p>
                            @if($institution->website_url)
                                <p><strong>Situs Resmi:</strong><br><a href="{{ $institution->website_url }}" target="_blank" class="text-brand-600 hover:underline">{{ $institution->website_url }}</a></p>
                            @endif
                        </div>

                        @if($institution->socialLinks->isNotEmpty())
                            <div class="pt-4 border-t border-slate-200 space-y-2">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Media Sosial Unit</span>
                                <div class="flex items-center gap-2">
                                    @foreach($institution->socialLinks as $link)
                                        <a href="{{ $link->url }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-600 transition">
                                            {{ ucfirst($link->platform) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
