@echo off
cd "C:\.Project\hmis"
del "app\Filament\Resources\UserResource.php" 2>nul
php artisan make:filament-resource User --generate
pause
