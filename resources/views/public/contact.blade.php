<x-layouts.public title="Hubungi Kami — Layanan & Informasi Terpadu" description="Hubungi layanan pelanggan, panitia PMB, dan kantor sekretariat Yayasan EduVista Nusantara.">
    <!-- Header -->
    <div class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Pusat Layanan & Bantuan</span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Hubungi Kami</h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Kami siap memberikan informasi lengkap seputar akademik, pendaftaran siswa baru, dan kunjungan kampus.
            </p>
        </div>
    </div>

    <section class="py-16 sm:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main HQ Contact -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-6">
                    <h3 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4">Sekretariat Yayasan</h3>
                    <div class="space-y-4 text-sm text-slate-600">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                            </div>
                            <div>
                                <strong class="block text-slate-900">Alamat Kantor Pusat</strong>
                                <span>{{ $settings['contact_address'] ?? 'Jl. Edukasi Terpadu No. 88, Jakarta Selatan' }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-accent-50 text-accent-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </div>
                            <div>
                                <strong class="block text-slate-900">Telepon & WhatsApp</strong>
                                <span>{{ $settings['contact_phone'] ?? '(021) 7890-1234' }}</span>
                                <span class="block text-xs text-slate-400">WA: {{ $settings['contact_whatsapp'] ?? '0812-9876-5432' }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <strong class="block text-slate-900">Email Resmi</strong>
                                <span>{{ $settings['contact_email'] ?? 'info@eduvista.test' }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <strong class="block text-slate-900">Jam Operasional</strong>
                                <span>{{ $settings['contact_operational_hours'] ?? 'Senin - Jumat: 07.30 - 16.00 WIB' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Unit Specific Contacts -->
                <div class="lg:col-span-2 space-y-6">
                    <h3 class="text-xl font-bold text-slate-900">Kontak Unit Pendidikan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($institutions as $inst)
                            <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm space-y-2">
                                <span class="text-xs font-bold text-brand-600 uppercase">{{ $inst->type }}</span>
                                <h4 class="font-bold text-slate-900">{{ $inst->name }}</h4>
                                <p class="text-xs text-slate-500">{{ $inst->address }}</p>
                                <div class="pt-2 flex flex-col gap-1 text-xs text-slate-700">
                                    <span>📞 {{ $inst->phone ?? '-' }}</span>
                                    <span>✉️ {{ $inst->email ?? '-' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
