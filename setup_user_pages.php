#!/usr/bin/env php
<?php

/*
 * This script creates the UserResource Pages directory and files
 * Run this with: php setup_user_pages.php
 */

$pagesDir = __DIR__ . '/app/Filament/Resources/UserResource/Pages';

// Create the Pages directory
if (!is_dir($pagesDir)) {
    mkdir($pagesDir, 0755, true);
    echo "✓ Created directory: {$pagesDir}\n";
}

// ListUsers.php
file_put_contents($pagesDir . '/ListUsers.php', '<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
');
echo "✓ Created ListUsers.php\n";

// CreateUser.php
file_put_contents($pagesDir . '/CreateUser.php', '<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
');
echo "✓ Created CreateUser.php\n";

// EditUser.php
file_put_contents($pagesDir . '/EditUser.php', '<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
');
echo "✓ Created EditUser.php\n";

echo "\n✅ All UserResource pages created successfully!\n";
echo "You can now access the User resource in Filament.\n";
