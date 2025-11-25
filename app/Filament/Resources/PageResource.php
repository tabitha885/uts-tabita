<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\RichEditor; // Untuk konten (LongText)
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section; // Untuk mengelompokkan form
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden; // Untuk kolom created_by/updated_by
use Illuminate\Support\Str; // Import ini untuk membuat slug
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Grid; // 👈 TAMBAHKAN INI!
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            // Layout dua kolom utama
            Grid::make(3)->schema([
                // KIRI: Main Content (Memakan 2 dari 3 kolom)
                Section::make('Konten Halaman')
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(150)
                            ->label('Judul Halaman')
                            // Auto-generate Slug dari Title
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(150)
                            ->unique(ignoreRecord: true) // Pastikan Slug unik
                            ->label('Slug URL'),

                        // Rich Editor untuk konten (LongText)
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->label('Isi Konten Halaman'),

                        // Gambar Utama
                        FileUpload::make('featured_image')
                            ->label('Gambar Utama (Opsional)')
                            ->directory('pages-featured')
                            ->image()
                            ->nullable(),
                    ]),
                
                // KANAN: Metadata & Setting (Memakan 1 dari 3 kolom)
                Section::make('Pengaturan & SEO')
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        // Status Publikasi
                        Toggle::make('is_published')
                            ->label('Publikasikan Halaman')
                            ->default(false),
                        
                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->nullable(),

                        // --- Kolom SEO ---
                        TextInput::make('meta_title')->maxLength(150)->label('Meta Title SEO'),
                        Textarea::make('meta_description')->rows(3)->maxLength(255)->label('Meta Deskripsi SEO'),
                        TextInput::make('meta_keywords')->maxLength(255)->label('Kata Kunci SEO'),
                        
                        // --- Kolom Created By / Updated By (Hidden) ---
                        // Kita akan mengisi ini menggunakan Filament Hooks
                        Hidden::make('created_by')->default(auth()->id()), 
                        Hidden::make('updated_by')->default(auth()->id())->required(false), 
                    ]),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('title')
                ->sortable()
                ->searchable()
                ->label('Judul Halaman'),
            
            TextColumn::make('slug')
                ->searchable(),

            IconColumn::make('is_published')
                ->boolean()
                ->label('Status Publikasi'),
                
            TextColumn::make('published_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
                
            // Menampilkan nama User (relasi)
            TextColumn::make('creator.name')
                ->label('Dibuat Oleh')
                ->sortable(),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
