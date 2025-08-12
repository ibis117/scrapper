<?php

namespace App\Console\Commands;

use App\DTO\ScrapConfig;
use App\Service\Companies\shared\SharedListScrap;
use App\Service\ListScrapService;
use Illuminate\Console\Command;

class TestBrowserCommand extends Command
{
    protected $signature = 'test:browser';

    protected $description = 'Command description';

    public function handle(): void
    {
//        $data = ScrapConfig::fromArray([
//            'consentSelector' => '.glue-cookie-notification-bar__accept',
//            'detailUrlSelector' => 'ul.spHGqe > li > a',
//            'nextPageSelector' => "[aria-label='Go to next page']",
//            'detailContentSelector' => "main.SxL7od",
//        ]);
        $data = ScrapConfig::fromArray([
            'consentSelector' => '',
            'detailUrlSelector' => 'ul#search-results > li a',
            'nextPageSelector' => "[data-page='next']",
            'detailContentSelector' => ".job-details",
        ]);
        $service = new ListScrapService(new SharedListScrap($data, 'https://careers.walmart.com/results?q=&page=1&sort=rank&expand=department,brand,type,rate&jobCareerArea=all'));
        $service->execute();

    }
}
