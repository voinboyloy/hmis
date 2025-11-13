<?php
// Create directory
$dir = __DIR__ . '/app/Filament/Resources/UserResource/Pages';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
    echo "Directory created successfully\n";
} else {
    echo "Directory already exists\n";
}

// Create ListUsers.php
$listUsersContent = <<<'PHP'
<?php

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

PHP;

file_put_contents($dir . '/ListUsers.php', $listUsersContent);
echo "Created ListUsers.php\n";

// Create CreateUser.php
$createUserContent = <<<'PHP'
<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}

PHP;

file_put_contents($dir . '/CreateUser.php', $createUserContent);
echo "Created CreateUser.php\n";

// Create EditUser.php
$editUserContent = <<<'PHP'
<?php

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

PHP;

file_put_contents($dir . '/EditUser.php', $editUserContent);
echo "Created EditUser.php\n";

echo "\nAll files created successfully!\n";
