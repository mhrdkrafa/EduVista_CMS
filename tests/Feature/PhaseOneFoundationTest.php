<?php

test('public home page renders layout with navbar, footer and seo tags', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('EduVista CMS');
    $response->assertSee('Lewati ke Konten Utama');
    $response->assertSee('PMB / Pendaftaran');
    $response->assertSee('Navigasi Utama');
    $response->assertSee('Informasi Kontak');
    $response->assertSee('og:site_name', false);
});

test('button blade component renders with expected variants and tags', function () {
    $htmlButton = (string) $this->blade('<x-button variant="primary" size="md">Simpan Data</x-button>');
    expect($htmlButton)->toContain('<button')
        ->toContain('bg-brand-600')
        ->toContain('Simpan Data');

    $htmlLink = (string) $this->blade('<x-button href="https://example.com" variant="accent" size="lg">Daftar</x-button>');
    expect($htmlLink)->toContain('<a href="https://example.com"')
        ->toContain('bg-accent-600')
        ->toContain('Daftar');
});

test('badge blade component renders with colors and dot', function () {
    $htmlBadge = (string) $this->blade('<x-badge color="success" dot>Aktif</x-badge>');
    expect($htmlBadge)->toContain('bg-emerald-100')
        ->toContain('bg-emerald-500')
        ->toContain('Aktif');
});

test('card blade component renders slots and classes', function () {
    $htmlCard = (string) $this->blade('<x-card hoverable>Body Konten</x-card>');
    expect($htmlCard)->toContain('Body Konten')
        ->toContain('hover:shadow-premium');
});

test('section header component renders kicker, title, and action slot', function () {
    $htmlHeader = (string) $this->blade('<x-section-header kicker="Info" title="Judul Utama" subtitle="Subdeskripsi"><x-slot name="action"><button>Aksi</button></x-slot></x-section-header>');
    expect($htmlHeader)->toContain('Info')
        ->toContain('Judul Utama')
        ->toContain('Subdeskripsi')
        ->toContain('Aksi');
});

test('empty state component renders title, description, and action slot', function () {
    $htmlEmpty = (string) $this->blade('<x-empty-state title="Belum ada data" description="Keterangan kosong"><x-slot name="action"><button>Tambah</button></x-slot></x-empty-state>');
    expect($htmlEmpty)->toContain('Belum ada data')
        ->toContain('Keterangan kosong')
        ->toContain('Tambah');
});

test('custom error 404 page renders properly', function () {
    $response = $this->get('/non-existent-page-route-404');

    $response->assertStatus(404);
    $response->assertSee('Halaman Tidak Ditemukan');
    $response->assertSee('Kembali ke Beranda');
});
