<x-layouts.public title="Penerimaan Siswa Baru (PMB) — Info & Pendaftaran Online" description="Informasi resmi pendaftaran peserta didik baru (PMB), persyaratan berkas, alur seleksi, dan rincian biaya.">
    <!-- Header -->
    <div class="bg-gradient-to-br from-slate-900 via-brand-950 to-slate-900 text-white py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-accent-500/20 border border-accent-400/40 text-accent-300 text-xs font-bold uppercase tracking-wider">
                Penerimaan Peserta Didik Baru
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                Penerimaan Siswa Baru (PMB)
            </h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Bergabunglah bersama Yayasan Pendidikan EduVista Nusantara. Dapatkan pendidikan holistik, fasilitas modern, dan bimbingan beasiswa prestasi.
            </p>
        </div>
    </div>

    @if($activeProgram)
        <section class="py-16 sm:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <!-- Program Overview Card -->
                <div class="p-8 sm:p-12 rounded-3xl bg-gradient-to-tr from-brand-900 to-slate-900 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-8 shadow-xl">
                    <div class="space-y-4 max-w-2xl">
                        <span class="px-3 py-1 rounded-full bg-brand-500 text-white text-xs font-bold uppercase">
                            TA {{ $activeProgram->academic_year }}
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-white">
                            {{ $activeProgram->title }}
                        </h2>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            {{ $activeProgram->description }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3 flex-shrink-0">
                        @if($activeProgram->registration_url)
                            <x-button href="{{ $activeProgram->registration_url }}" target="_blank" variant="accent" size="lg" class="shadow-xl">
                                Isi Formulir Online
                            </x-button>
                        @endif
                        <x-button href="{{ route('admissions.show', $activeProgram->slug) }}" variant="outline" size="lg" class="text-white border-slate-600 hover:bg-slate-800">
                            Rincian Syarat & Biaya
                        </x-button>
                    </div>
                </div>

                <!-- 1. Requirements -->
                @if($activeProgram->requirements->isNotEmpty())
                    <div class="space-y-6">
                        <x-section-header kicker="Berkas Pendaftaran" title="Persyaratan Calon Peserta Didik" description="Kelengkapan dokumen yang wajib dipersiapkan saat pendaftaran." />
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($activeProgram->requirements as $req)
                                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-4">
                                    <div class="w-8 h-8 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center font-bold flex-shrink-0 text-sm">
                                        ✓
                                    </div>
                                    <div class="space-y-1">
                                        <h4 class="font-bold text-slate-900 text-base">{{ $req->title }}</h4>
                                        <p class="text-xs text-slate-600 leading-relaxed">{{ $req->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 2. Steps -->
                @if($activeProgram->steps->isNotEmpty())
                    <div class="space-y-6">
                        <x-section-header kicker="Prosedur Seleksi" title="Alur & Tahapan Pendaftaran" description="Panduan langkah demi langkah proses penerimaan siswa baru." />
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach($activeProgram->steps as $step)
                                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                                    <span class="text-xs font-bold text-accent-600 uppercase tracking-wider">Langkah {{ $loop->iteration }}</span>
                                    <h4 class="font-bold text-slate-900 text-base">{{ $step->title }}</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $step->description }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 3. Tuition Fees -->
                @if($activeProgram->fees->isNotEmpty())
                    <div class="space-y-6">
                        <x-section-header kicker="Investasi Pendidikan" title="Rincian Komponen Biaya" description="Transparansi biaya formulir, seragam, SPP, dan pengembangan." />
                        <div class="bg-slate-50 rounded-3xl border border-slate-200/80 overflow-hidden divide-y divide-slate-200">
                            @foreach($activeProgram->fees as $fee)
                                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-base">{{ $fee->name }}</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $fee->description }}</p>
                                    </div>
                                    <span class="text-lg font-black text-brand-600">
                                        {{ $fee->formatted_amount }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 4. FAQs -->
                @if($activeProgram->faqs->isNotEmpty())
                    <div class="space-y-6">
                        <x-section-header kicker="Tanya Jawab" title="Pertanyaan Sering Diajukan" description="Jawaban atas pertanyaan seputar seleksi dan administrasi PMB." />
                        <div class="space-y-4" x-data="{ openFaq: null }">
                            @foreach($activeProgram->faqs as $i => $faq)
                                <div class="p-5 rounded-2xl border border-slate-200 bg-white space-y-2">
                                    <button @click="openFaq = (openFaq === {{ $i }} ? null : {{ $i }})" class="w-full flex items-center justify-between font-bold text-slate-900 text-left">
                                        <span>{{ $faq->question }}</span>
                                        <span class="text-brand-600 font-bold" x-text="openFaq === {{ $i }} ? '−' : '+'"></span>
                                    </button>
                                    <div x-show="openFaq === {{ $i }}" x-cloak class="pt-2 text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                                        {{ $faq->answer }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @else
        <div class="py-24 max-w-4xl mx-auto px-4">
            <x-empty-state title="Belum Ada Gelombang PMB Aktif" description="Informasi pendaftaran siswa baru tahun ajaran berikutnya akan segera dipublikasikan." />
        </div>
    @endif
</x-layouts.public>
