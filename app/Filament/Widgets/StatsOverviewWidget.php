<?php

namespace App\Filament\Widgets;

use App\Models\AdmissionProgram;
use App\Models\Document;
use App\Models\Institution;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalStudents = Institution::sum('student_count');
        $activeInstitutions = Institution::where('is_active', true)->count();
        $publishedPosts = Post::where('status', 'published')->count();
        $openAdmissions = AdmissionProgram::where('status', 'open')->count();

        return [
            Stat::make('Total Peserta Didik', number_format($totalStudents, 0, ',', '.'))
                ->description("Dari {$activeInstitutions} unit pendidikan aktif")
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Artikel & Berita Tayang', $publishedPosts)
                ->description('Publikasi aktif di website')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),

            Stat::make('Gelombang PMB Aktif', $openAdmissions)
                ->description('Penerimaan siswa baru dibuka')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('warning'),

            Stat::make('Dokumen & Berkas', Document::count())
                ->description('Brosur, panduan, formulir')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('info'),
        ];
    }
}
