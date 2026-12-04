<?php

namespace Tests\Architecture;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

final class LayerDependencyTest extends TestCase
{
    public function test_catalog_domain_does_not_depend_on_framework_or_adapters(): void
    {
        foreach (['Catalog/Domain', 'Cart/Domain', 'Orders/Domain'] as $directory) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path('Modules/'.$directory), FilesystemIterator::SKIP_DOTS));

            foreach ($files as $file) {
                if (! $file->isFile() || $file->getExtension() !== 'php') {
                    continue;
                }

                $contents = file_get_contents($file->getPathname());
                $this->assertIsString($contents);
                $this->assertDoesNotMatchRegularExpression('/\b(?:Illuminate|Filament|Livewire|Inertia)\\\\/', $contents, $file->getPathname());
                $this->assertStringNotContainsString('Eloquent', $contents, $file->getPathname());
            }
        }
    }

    public function test_catalog_application_does_not_depend_on_laravel_adapters(): void
    {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path('Modules/Catalog/Application'), FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $contents = file_get_contents($file->getPathname());
            $this->assertIsString($contents);
            $this->assertDoesNotMatchRegularExpression('/\b(?:Illuminate|Filament|Livewire|Inertia)\\\\/', $contents, $file->getPathname());
        }
    }
}
