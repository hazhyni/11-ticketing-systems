<?php

namespace App\Filament\Resources\Vendors\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->columns([
                        'sm' => 1,
                        'xl' => 1,
                        '2xl' => 1,
                    ])
                    ->schema([
                        Section::make('Company Details')->schema([
                            TextInput::make('vendor_code')->label('ID Vendor'),
                            TextInput::make('vendor_tax_id')->label('Tax ID'),
                            TextInput::make('vendor_name')->label('Nama Vendor'),

                            TextInput::make('vendor_contact_person')->label('Nama PIC Vendor'),
                            TextInput::make('vendor_email')->label('Email Vendor'),
                            TextInput::make('vendor_phone')->label('No. Telp Vendor'),
                        ])->columnSpan(1),
                        Section::make('Informasi Kontrak')->schema([
                            DatePicker::make('contract_date')->label('Masa Kontrak'),
                            DatePicker::make('expiry_date')->label('Akhir Kontrak'),
                            Textarea::make('vendor_address')->label('Alamat Vendor'),
                            Toggle::make('vendor_status')
                                ->label('Status Vendor')
                                ->onColor('success')
                                ->offColor('danger')
                                ->onIcon(Heroicon::CheckCircle)
                                ->offIcon(Heroicon::XCircle)
                                ->inline(false),
                        ])->columnSpan(1),
                    ])->columnSpan('full'),
            ]);
    }
}
