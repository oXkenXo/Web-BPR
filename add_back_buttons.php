<?php

$dir = __DIR__ . '/app/Filament/Resources';

$resources = glob($dir . '/*', GLOB_ONLYDIR);

$backAction = <<<PHP
    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
PHP;

$createBackAction = <<<PHP
    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left'),
        ];
    }
PHP;


foreach ($resources as $res) {
    $pagesDir = $res . '/Pages';
    if (!is_dir($pagesDir)) continue;

    $files = glob($pagesDir . '/*.php');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $basename = basename($file);
        
        if (str_starts_with($basename, 'Edit')) {
            // Edit pages usually have getHeaderActions returning DeleteAction.
            if (str_contains($content, 'function getHeaderActions(): array') && !str_contains($content, "make('back')")) {
                $content = str_replace(
                    "protected function getHeaderActions(): array\n    {\n        return [", 
                    $backAction, 
                    $content
                );
                
                // also handle CRLF
                $content = str_replace(
                    "protected function getHeaderActions(): array\r\n    {\r\n        return [", 
                    $backAction, 
                    $content
                );
                
                file_put_contents($file, $content);
            }
        } elseif (str_starts_with($basename, 'Create')) {
            // Create pages usually don't have getHeaderActions.
            if (!str_contains($content, 'function getHeaderActions(): array')) {
                // Find the closing brace of the class and insert the method before it.
                $content = preg_replace(
                    '/}\s*$/', 
                    "\n" . $createBackAction . "\n}\n", 
                    $content
                );
                file_put_contents($file, $content);
            }
        }
    }
}

echo "Done modifying CMS pages.";
