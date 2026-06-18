<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Manajemen Nilai Siswa';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Profil & Pengesahan')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nama_siswa')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nama_instruktur')
                            ->label('Nama Sensei / Instruktur')
                            ->placeholder('Contoh: Angga Sensei')
                            ->maxLength(255),
                    ]),
                
                Forms\Components\Section::make('Nilai Harian & Tugas (Skala 1-10)')
                    ->description('Kosongkan jika mapel/tugas tidak ada.')
                    ->columns(3) // Dibuat 3 kolom agar lebih rapi
                    ->schema([
                        Forms\Components\TextInput::make('nilai_kanji_goi')
                            ->label('Nilai Kanji/Goi')
                            ->numeric()->minValue(1)->maxValue(10),
                        Forms\Components\TextInput::make('nilai_bunpou')
                            ->label('Nilai Bunpou')
                            ->numeric()->minValue(1)->maxValue(10),
                        Forms\Components\TextInput::make('nilai_choukai')
                            ->label('Nilai Choukai')
                            ->numeric()->minValue(1)->maxValue(10),
                        Forms\Components\TextInput::make('nilai_kaiwa')
                            ->label('Nilai Kaiwa')
                            ->numeric()->minValue(1)->maxValue(10),
                        Forms\Components\TextInput::make('nilai_tugas')
                            ->label('Nilai Tugas (Kadai)')
                            ->numeric()->minValue(1)->maxValue(10),
                    ]),

                Forms\Components\Section::make('Evaluasi Ujian (Skala 1-10)')
                    ->description('Aktifkan toggle untuk menginput nilai ujian saat musim ujian tiba.')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Group::make([
                            Forms\Components\Toggle::make('is_chuukan_active')
                                ->label('Adakan Chuukan Tesuto (UTS)')
                                ->live(), // Wajib Live agar reaktif
                            Forms\Components\TextInput::make('nilai_chuukan')
                                ->label('Nilai Chuukan Tesuto')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(10)
                                // Hanya muncul jika toggle UTS nyala
                                ->visible(fn (Get $get): bool => $get('is_chuukan_active') === true),
                        ]),
                        Forms\Components\Group::make([
                            Forms\Components\Toggle::make('is_kimatsu_active')
                                ->label('Adakan Kimatsu Shiken (UAS)')
                                ->live(),
                            Forms\Components\TextInput::make('nilai_kimatsu')
                                ->label('Nilai Kimatsu Shiken')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(10)
                                // Hanya muncul jika toggle UAS nyala
                                ->visible(fn (Get $get): bool => $get('is_kimatsu_active') === true),
                        ]),
                    ]),

                Forms\Components\Section::make('Catatan Evaluasi')
                    ->schema([
                        Forms\Components\RichEditor::make('note_siswa')
                            ->label('Note Siswa')
                            ->toolbarButtons([
                                'bold', 'italic', 'underline', 'strike',
                                'h2', 'h3', 'bulletList', 'orderedList',
                                'redo', 'undo',
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_siswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('nilai_kanji_goi')->label('Kanji')->default('-'),
                Tables\Columns\TextColumn::make('nilai_bunpou')->label('Bunpou')->default('-'),
                Tables\Columns\TextColumn::make('nilai_choukai')->label('Choukai')->default('-'),
                Tables\Columns\TextColumn::make('nilai_kaiwa')->label('Kaiwa')->default('-'),
                Tables\Columns\TextColumn::make('nilai_tugas')->label('Tugas')->default('-'),
                Tables\Columns\TextColumn::make('Rata-rata')
                    ->state(fn (Student $record): string => number_format($record->rata_rata, 2))
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 8 => 'success',
                        $state >= 5 => 'warning',
                        default => 'danger',
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('Di atas rata-rata (>7)')
                    ->query(fn (Builder $query): Builder => 
                        $query->whereRaw('
                            (COALESCE(nilai_kanji_goi, 0) + COALESCE(nilai_bunpou, 0) + COALESCE(nilai_choukai, 0) + COALESCE(nilai_kaiwa, 0) + COALESCE(nilai_tugas, 0) + COALESCE(nilai_chuukan, 0) + COALESCE(nilai_kimatsu, 0)) / 
                            NULLIF((CASE WHEN nilai_kanji_goi IS NOT NULL THEN 1 ELSE 0 END) + (CASE WHEN nilai_bunpou IS NOT NULL THEN 1 ELSE 0 END) + (CASE WHEN nilai_choukai IS NOT NULL THEN 1 ELSE 0 END) + (CASE WHEN nilai_kaiwa IS NOT NULL THEN 1 ELSE 0 END) + (CASE WHEN nilai_tugas IS NOT NULL THEN 1 ELSE 0 END) + (CASE WHEN nilai_chuukan IS NOT NULL THEN 1 ELSE 0 END) + (CASE WHEN nilai_kimatsu IS NOT NULL THEN 1 ELSE 0 END), 0) > 7
                        ')
                    )
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\Action::make('export_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (Student $record) => route('student.pdf', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}