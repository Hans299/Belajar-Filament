<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Filament\Resources\BeritaResource\RelationManagers;
use App\Models\Berita;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

// --- Impor Kustomisasi ---
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
// --- Batas Impor ---

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // --- Kolom Kiri (Konten Utama) ---
                Forms\Components\Group::make()->schema([
                    TextInput::make('judul') // <-- Dari migrasi 'judul'
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                    
                    TextInput::make('slug') // <-- Dari migrasi 'slug'
                        ->required()
                        ->unique(ignoreRecord: true),

                    RichEditor::make('isi') // <-- DARI 'Textarea' MENJADI 'RichEditor'
                        ->required()
                        ->columnSpanFull(),
                ])->columnSpan(2),

                // --- Kolom Kanan (Pengaturan) ---
                Forms\Components\Group::make()->schema([
                    FileUpload::make('gambar') // <-- DARI 'TextInput' MENJADI 'FileUpload'
                        ->label('Gambar Utama')
                        ->image()
                        ->directory('berita'), // Simpan di storage/app/public/berita

                    Select::make('status') // <-- DARI 'TextInput' MENJADI 'Select'
                        ->options([
                            'draft' => 'Draft',
                            'published' => 'Published',
                        ])->required()->default('draft'),

                    Select::make('kategori_id') // <-- DARI 'TextInput' MENJADI 'Select'
                        ->label('Kategori')
                        ->relationship('kategori', 'name') // 'kategori' = relasi di Model Berita
                        ->required()
                        ->searchable(),

                    Select::make('user_id') // <-- DARI 'TextInput' MENJADI 'Select'
                        ->label('Author')
                        ->relationship('author', 'name') // 'author' = relasi di Model Berita
                        ->required()
                        ->default(auth()->id())
                        ->searchable(),
                ])->columnSpan(1),
            ])->columns(3); // Layout 3 kolom (2 kiri, 1 kanan)
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar') // <-- DARI 'TextColumn' MENJADI 'ImageColumn'
                    ->label('Gambar')
                    ->square(),

                TextColumn::make('judul')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori.name') // <-- DARI 'kategori_id' MENJADI 'kategori.name'
                    ->label('Kategori')
                    ->sortable(),

                TextColumn::make('author.name') // <-- DARI 'user_id' MENJADI 'author.name'
                    ->label('Author')
                    ->sortable(),

                TextColumn::make('status') // <-- Ditambah 'badge()'
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                    }),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    }
}