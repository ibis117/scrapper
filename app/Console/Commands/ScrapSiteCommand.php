<?php

namespace App\Console\Commands;

use App\Service\Companies\google\GoogleListScrap;
use App\Service\Companies\zspace\ZSpaceDetailScrap;
use App\Service\Companies\zspace\ZSpaceListScrap;
use App\Service\ListScrapService;
use Illuminate\Console\Command;

class ScrapSiteCommand extends Command
{
    protected $signature = 'scrap:site';

    protected $description = 'Scrap Job Detail of Company Website';

    public function handle(): void
    {
        $tasks = [
            new ListScrapService(new GoogleListScrap()),
            new ListScrapService(new ZSpaceListScrap()),
        ];
    }
}
