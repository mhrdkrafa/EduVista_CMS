<x-layouts.public title="Tentang Kami — Profil Yayasan Pendidikan EduVista Nusantara" description="Mengenal lebih dekat visi, misi, sejarah, dan nilai-nilai keunggulan Yayasan Pendidikan EduVista Nusantara.">
    <!-- Breadcrumb & Header Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Profil Yayasan & Lembaga</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Tentang EduVista Nusantara</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Membangun ekosistem pendidikan berwawasan global yang berlandaskan integritas, kecerdasan digital, dan akhlak mulia.
            </p>
        </div>
    </div>

    <!-- Vision & Mission -->
    <section class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div class="p-8 rounded-3xl bg-brand-50 border border-brand-100 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center font-black text-xl shadow-md">
                        V
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900">Visi Lembaga</h2>
                    <p class="text-slate-700 leading-relaxed text-base">
                        {{ $vision ?? 'Menjadi pusat keunggulan pendidikan terintegrasi yang unggul dalam teknologi, berwawasan global, dan berakar pada nilai-nilai budi pekerti luhur.' }}
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-amber-50 border border-amber-100 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-accent-600 text-white flex items-center justify-center font-black text-xl shadow-md">
                        M
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900">Misi Lembaga</h2>
                    <div class="text-slate-700 leading-relaxed text-base whitespace-pre-line">
                        {{ $mission ?? "1. Menyelenggarakan pendidikan berkualitas berbasis kurikulum holistik dan teknologi terkini.\n2. Membentuk generasi pembelajar yang adaptif dan berkarakter.\n3. Mengembangkan ekosistem belajar yang kolaboratif dan inklusif." }}
                    </div>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 p-8 rounded-3xl bg-slate-900 text-white text-center">
                <div class="space-y-1">
                    <span class="text-3xl sm:text-4xl font-black text-brand-400">{{ $institutions->count() }}</span>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Unit Pendidikan</p>
                </div>
                <div class="space-y-1">
                    <span class="text-3xl sm:text-4xl font-black text-accent-400">{{ number_format($totalStudents, 0, ',', '.') }}</span>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Peserta Didik</p>
                </div>
                <div class="space-y-1">
                    <span class="text-3xl sm:text-4xl font-black text-emerald-400">{{ $totalTeachers }}</span>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Guru & Dosen</p>
                </div>
                <div class="space-y-1">
                    <span class="text-3xl sm:text-4xl font-black text-purple-400">100%</span>
                    <p class="text-xs text-slate-400 uppercase font-semibold">Terakreditasi</p>
                </div>
            </div>

            <!-- Core Values -->
            <div class="space-y-8">
                <x-section-header kicker="Nilai Luhur" title="Pilar Utama Karakter EduVista" description="Fondasi pembentukan kepribadian civitas akademika kami." />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-6 rounded-2xl border border-slate-200 bg-white space-y-3 shadow-sm hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center font-bold">01</div>
                        <h3 class="text-lg font-bold text-slate-900">Integritas & Akhlak</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Menjunjung tinggi kejujuran akademik, etika digital, dan rasa hormat kepada sesama manusia serta lingkungan.</p>
                    </div>
                    <div class="p-6 rounded-2xl border border-slate-200 bg-white space-y-3 shadow-sm hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-accent-100 text-accent-700 flex items-center justify-center font-bold">02</div>
                        <h3 class="text-lg font-bold text-slate-900">Inovasi & Daya Kritis</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Mendorong semangat bereksplorasi, riset terpadu, computational thinking, dan keberanian menciptakan solusi baru.</p>
                    </div>
                    <div class="p-6 rounded-2xl border border-slate-200 bg-white space-y-3 shadow-sm hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">03</div>
                        <h3 class="text-lg font-bold text-slate-900">Kolaborasi Global</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Membangun jejaring sinergi lintas disiplin dan berwawasan internasional tanpa melupakan jati diri budaya nusantara.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
