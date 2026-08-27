<x-layouts.public title="Beranda — Platform Portal Pendidikan Terpadu" description="Selamat datang di portal resmi yayasan dan unit pendidikan EduVista CMS. Informasi akademik, prestasi, dan pendaftaran siswa baru.">
    @if(isset($sections) && $sections->isNotEmpty())
        @foreach($sections as $sec)
            @php
                $data = $sectionData[$sec->id] ?? [];
                $componentName = 'sections.' . str_replace('_', '-', $sec->type);
            @endphp
            <x-dynamic-component 
                :component="$componentName" 
                :section="$sec"
                :config="(array) ($sec->config ?? [])"
                :siteSettings="$siteSettings ?? []"
                v-bind="$data"
                @class(['w-full'])
                {{-- unpack data array into properties --}}
                :slides="$data['slides'] ?? collect()"
                :activeAdmission="$data['activeAdmission'] ?? null"
                :institutions="$data['institutions'] ?? collect()"
                :posts="$data['posts'] ?? collect()"
                :events="$data['events'] ?? collect()"
                :albums="$data['albums'] ?? collect()"
            />
        @endforeach
    @else
        <!-- Fallback if no sections seeded yet -->
        <section class="py-24 text-center">
            <x-empty-state title="Beranda Belum Dikonfigurasi" description="Silakan aktifkan section beranda di panel admin." />
        </section>
    @endif
</x-layouts.public>
