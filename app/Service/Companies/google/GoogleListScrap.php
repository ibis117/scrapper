<?php

namespace App\Service\Companies\google;

use App\Service\Contract\ListPageContract;
use App\Service\DetailScrapService;
use PlaywrightPhp\Resources\Browser;
use PlaywrightPhp\Resources\Page;

class GoogleListScrap implements ListPageContract
{

    public function nextPage(?Page $page, string $html): string|null
    {
        $nextPage = $page->getByRole("link", [
            "name" => "Go to next page"
        ])->first();
        if ($nextPage->count() == 0) {
            return null;
        }
        $nextPage->click();
        $url = $page->url();
        $page->goBack();
        return $url;
    }

    public function onSuccess(?Browser $browser, ?Page $page, string $html): void
    {
        $page->click("text=Agree");
        $detailButtons = $page->locator('ul.spHGqe > li')->all();
        $urls = [];
        foreach ($detailButtons as $detailButton) {
            $detailButton->locator('a')->first()->click();
            $urls[] = $page->url();
            $detailScrap = new GoogleDetailScrap($page->url());
            $newDetailPage  = $browser->newPage();
            (new DetailScrapService($newDetailPage, $detailScrap))->execute();
            $newDetailPage->close();
            $page->goBack();
            $page->waitForLoadState();
        }
        //TODO process url data
    }


    public function onError(string $message): void
    {

    }

    public function useHeadlessDriver(): bool
    {
        return true;
    }

    public function scrapUrl(): string
    {
        return 'https://www.google.com/about/careers/applications/jobs/results';
    }
}
