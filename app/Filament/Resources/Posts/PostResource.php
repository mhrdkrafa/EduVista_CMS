<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Category;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten & Publikasi';

    protected static ?string $navigationLabel = 'Berita & Artikel';

    protected static ?string $modelLabel = 'Artikel / Berita';

    protected static ?string $pluralModelLabel = 'Daftar Berita & Artikel';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Utama')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Judul Post')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                            TextInput::make('slug')
                                ->label('Slug URL')
                                ->required()
                                ->unique(ignoreRecord: true),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('type')
                                ->label('Tipe Konten')
                                ->options([
                                    'news' => 'Berita (News)',
                                    'article' => 'Artikel Edukasi',
                                    'announcement' => 'Pengumuman Resmi',
                                    'reflection' => 'Opini & Refleksi',
                                ])
                                ->default('news')
                                ->required(),
                            Select::make('category_id')
                                ->label('Kategori')
                                ->options(Category::where('type', 'post')->pluck('name', 'id'))
                                ->searchable()
                                ->required(),
                            Select::make('institution_id')
                                ->label('Unit Pendidikan (Opsional)')
                                ->relationship('institution', 'name')
                                ->placeholder('Semua Unit / Yayasan')
                                ->searchable(),
                        ]),
                        Select::make('tags')
                            ->label('Tag / Topik')
                            ->relationship('tags', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                        Textarea::make('excerpt')
                            ->label('Kutipan / Ringkasan (Excerpt)')
                            ->rows(3),
                        RichEditor::make('body')
                            ->label('Isi Lengkap Konten')
                            ->columnSpanFull()
                            ->required(),
                    ]),

                Section::make('Media & Publikasi')
                    ->schema([
                        FileUpload::make('featured_image_path')
                            ->label('Gambar Utama (Featured Image)')
                            ->image()
                            ->directory('posts/featured')
                            ->imageResizeMode('cover'),
                        Grid::make(3)->schema([
                            Select::make('status')
                                ->label('Status Publikasi')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Dipublikasikan (Published)',
                                    'archived' => 'Diarsipkan (Archived)',
                                ])
                                ->default('draft')
                                ->required(),
                            DateTimePicker::make('published_at')
                                ->label('Jadwal Tayang')
                                ->default(now()),
                            Toggle::make('is_featured')
                                ->label('Sematkan sebagai Berita Utama')
                                ->default(false),
                        ]),
                        Hidden::make('author_id')
                            ->default(fn () => Auth::id()),
                    ]),

                Section::make('Search Engine Optimization (SEO)')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('Custom SEO Title')
                            ->maxLength(70),
                        Textarea::make('seo_description')
                            ->label('Custom Meta Description')
                            ->rows(2)
                            ->maxLength(160),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image_path')
                    ->label('Sampul'),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->description(fn (Post $record) => $record->category?->name ?? 'Tanpa Kategori'),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->colors([
                        'primary' => 'news',
                        'success' => 'article',
                        'warning' => 'announcement',
                    ]),
                TextColumn::make('institution.name')
                    ->label('Unit')
                    ->placeholder('Yayasan Global')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'danger' => 'draft',
                        'success' => 'published',
                        'gray' => 'archived',
                    ]),
                IconColumn::make('is_featured')
                    ->label('Utama')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ]),
                SelectFilter::make('type')
                    ->options([
                        'news' => 'Berita',
                        'article' => 'Artikel',
                        'announcement' => 'Pengumuman',
                    ]),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
