<?php

namespace App\Filament\Resources;

use Filament\Tables;
use App\Models\Prodi;
use App\Models\Fakultas;
use App\Models\Provinsi;
use Filament\Forms\Form;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Filament\Tables\Table;
use App\Models\CalonMahasiswa;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use App\Filament\Resources\DataPendaftarResource\Pages;

class DataPendaftarResource extends Resource
{
    protected static ?string $model = CalonMahasiswa::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Pendaftar';

    public static function getPluralLabel(): string
    {
        return 'Data Pendaftar';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('nama_lengkap')->required(),
                        TextInput::make('email')->email()->required(),

                        Select::make('jenis_kelamin')
                            ->options([
                                'Pria' => 'Pria',
                                'Wanita' => 'Wanita',
                            ])->required(),

                        Select::make('agama')
                            ->options([
                                'Islam'=>'Islam',
                                'Katolik'=>'Katolik',
                                'Kristen'=>'Kristen',
                                'Hindu'=>'Hindu',
                                'Budha'=>'Budha'
                            ])->required(),

                        Select::make('status_menikah')
                            ->options([
                                'Belum Menikah' => 'Belum Menikah',
                                'Menikah' => 'Menikah',
                                'Janda/Duda' => 'Janda/Duda',
                            ])->required(),

                        Select::make('kewarganegaraan')
                            ->options([
                                'WNI Asli' => 'WNI Asli',
                                'WNI Keturunan' => 'WNI Keturunan',
                                'WNA' => 'WNA',
                            ])->required(),

                        TextInput::make('alamat_ktp')->required(),
                        TextInput::make('alamat_sekarang')->required(),

                        Select::make('provinsi_id')
                            ->label('Provinsi')
                            ->options(Provinsi::pluck('nama', 'id'))
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn ($set) => $set('kabupaten_kota_id', null))
                            ->required(),

                        Select::make('kabupaten_kota_id')
                            ->label('Kabupaten/Kota')
                            ->options(function ($get) {
                                return Kabupaten::where('provinsi_id', $get('provinsi_id'))
                                    ->pluck('nama', 'id');
                            })
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn ($set) => $set('kecamatan_id', null))
                            ->required(),

                        Select::make('kecamatan_id')
                            ->label('Kecamatan')
                            ->options(function ($get) {
                                return Kecamatan::where('kabupaten_kota_id', $get('kabupaten_kota_id'))
                                    ->pluck('nama', 'id');
                            })
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn ($set) => $set('kelurahan_id', null))
                            ->required(),

                        Select::make('kelurahan_id')
                            ->label('Kelurahan')
                            ->options(function ($get) {
                                return Kelurahan::where('kecamatan_id', $get('kecamatan_id'))
                                    ->pluck('nama', 'id');
                            })
                            ->searchable()
                            ->required(),

                        TextInput::make('nomor_telepon')
                            ->label('Nomor Telepon (Orang Tua/Wali)')
                            ->required()
                            ->numeric(),

                        TextInput::make('nomor_hp')
                            ->label('Nomor HP')
                            ->required()
                            ->numeric(),

                        TextInput::make('tempat_lahir')->required(),
                        DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required(),
                        TextInput::make('negara_lahir')
                            ->label('Negara Lahir (Isi jika anda WNA/WNI Keturunan)')
                            ->nullable(),

                        Select::make('jalur_pendaftaran')
                            ->options([
                                'Seleksi Rapor' => 'Seleksi Rapor',
                                'Alumni' => 'Alumni',
                            ])->required(),

                        Select::make('status_pendaftar')
                            ->options([
                                'Baru' => 'Baru',
                                'Pindahan Luar Kampus' => 'Pindahan Luar Kampus',
                                'Pindahan Luar Fakultas' => 'Pindahan Luar Fakultas',
                                'Pindahan Luar Prodi' => 'Pindahan Luar Prodi',
                            ])->required(),

                        Select::make('fakultas_pilihan_1')
                            ->label('Fakultas Pilihan 1')
                            ->options(Fakultas::pluck('nama','id'))
                            ->reactive()
                            ->afterStateUpdated(fn ($set) => $set('prodi_pilihan_1', null))
                            ->required(),

                        Select::make('prodi_pilihan_1')
                            ->label('Prodi Pilihan 1')
                            ->options(function ($get) {
                                return Prodi::where('fakultas_id', $get('fakultas_pilihan_1'))
                                    ->pluck('nama','id');
                            })
                            ->required(),

                        Select::make('fakultas_pilihan_2')
                            ->label('Fakultas Pilihan 2')
                            ->options(Fakultas::pluck('nama','id'))
                            ->reactive()
                            ->afterStateUpdated(fn ($set) => $set('prodi_pilihan_2', null))
                            ->required(),

                        Select::make('prodi_pilihan_2')
                            ->label('Prodi Pilihan 2')
                            ->options(function ($get) {
                                return Prodi::where('fakultas_id',$get('fakultas_pilihan_2'))
                                    ->pluck('nama','id');
                            })
                            ->required(),

                        Select::make('disabilitas')
                            ->options([
                                'Tidak' => 'Tidak',
                                'Ya' => 'Ya',
                            ])->required(),

                        Select::make('sumber_pembiayaan')
                            ->options([
                                'Sendiri' => 'Sendiri',
                                'Orang Tua' => 'Orang Tua',
                                'Beasiswa' => 'Beasiswa',
                            ])->required(),

                        Select::make('alasan_prodi_1')
                            ->label('Alasan Memilih Prodi Pilihan 1')
                            ->options([
                                'Fasilitas Lengkap' => 'Fasilitas Lengkap',
                                'Biaya Terjangkau' => 'Biaya Terjangkau',
                                'Rekomendasi Orang Tua' => 'Rekomendasi Orang Tua',
                            ])->required(),

                        Select::make('sumber_info')
                            ->label('Sumber Informasi Kampus')
                            ->options([
                                'TikTok' => 'TikTok',
                                'YouTube' => 'YouTube',
                                'Instagram' => 'Instagram',
                            ])->required(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('nomor_hp'),
                Tables\Columns\TextColumn::make('status_pembayaran')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Action::make('accept')
                    ->label('Accept')
                    ->color('success')
                    ->action(function (CalonMahasiswa $record) {
                        $record->status_pembayaran = 'paid';
                        $record->save();
                    })
                    ->requiresConfirmation()
                    ->visible(fn (CalonMahasiswa $record) => $record->status_pembayaran === 'pending'),

                Action::make('download')
                    ->icon('heroicon-o-arrow-down')
                    ->url(fn (CalonMahasiswa $record) => $record->bukti_pembayaran ? asset('storage/bukti_pembayaran/'.$record->bukti_pembayaran) : '#')
                    ->openUrlInNewTab()
                    ->visible(fn (CalonMahasiswa $record) => $record->bukti_pembayaran !== null),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDataPendaftars::route('/'),
            'edit' => Pages\EditDataPendaftar::route('/{record}/edit'),
        ];
    }
}
