<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Support\Str; // PENTING: untuk generate slug otomatis
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Grid::make(3)->schema([
                // KIRI: Main Content (2/3 kolom)
                Section::make('Konten Artikel')
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        // Select Kategori
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required()
                            ->label('Kategori'),

                        // Judul (dengan Auto-Slug)
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->label('Judul Post')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        // Slug
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('Slug URL'),

                        // Rich Editor untuk Konten
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull()
                            ->label('Isi Konten'),

                        // Gambar Utama
                        FileUpload::make('featured_image')
                            ->label('Gambar Utama')
                            ->directory('posts-featured')
                            ->image()
                            ->nullable(),
                    ]),

                // KANAN: Metadata & Setting (1/3 kolom)
                Section::make('Pengaturan & SEO')
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        // Status Publikasi
                        Toggle::make('is_published')
                            ->label('Publikasikan Artikel')
                            ->default(false),

                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->nullable(),

                        // --- Kolom SEO ---
                        TextInput::make('meta_title')->maxLength(150)->label('Meta Title SEO'),
                        Textarea::make('meta_description')->rows(3)->maxLength(255)->label('Meta Deskripsi SEO'),

                        // --- Kolom Created By / Updated By (Hidden) ---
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

            ImageColumn::make('featured_image') 
                ->label('Gambar Utama')
                ->disk('public') 
                ->visibility('public'),

            TextColumn::make('title')
                ->sortable()
                ->searchable()
                ->label('Judul Artikel'),

            TextColumn::make('category.name') // Menampilkan nama Kategori dari relasi
                ->sortable()
                ->label('Kategori'),

            IconColumn::make('is_published')
                ->boolean()
                ->label('Status Publikasi'),

            TextColumn::make('creator.name')
                ->label('Dibuat Oleh')
                ->sortable(),

            TextColumn::make('published_at')
                ->dateTime()
                ->sortable(),
        ])
        // ... (actions dan bulkActions)
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
