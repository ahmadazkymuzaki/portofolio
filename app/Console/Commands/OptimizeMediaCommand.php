<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Services\ImageVariantService;
use Illuminate\Console\Command;

class OptimizeMediaCommand extends Command
{
    protected $signature = 'media:optimize {--force : Rebuild copies that already exist}';

    protected $description = 'Create smaller WebP copies of uploaded photos so the public pages load faster';

    public function handle()
    {
        if (! ImageVariantService::isAvailable()) {
            $this->error('The PHP GD extension with WebP support is not enabled. Enable it, then run this command again.');
            return Command::FAILURE;
        }

        $total = 0;
        Media::query()->orderBy('id')->each(function (Media $media) use (&$total) {
            $count = ImageVariantService::generate($media, (bool) $this->option('force'));
            $total += $count;
            if ($count > 0) {
                $this->line("{$media->original_name}: {$count} smaller copies");
            }
        });

        $this->info("Done. {$total} smaller copies created.");
        return Command::SUCCESS;
    }
}
