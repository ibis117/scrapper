<?php

namespace App\Service\Companies\zscaler;

use App\Service\Companies\google\GoogleDetailScrap;
use App\Service\Contract\ListPageContract;
use App\Service\DetailScrapService;
use PlaywrightPhp\Resources\Browser;
use PlaywrightPhp\Resources\Page;

class ZScalerListScrap implements ListPageContract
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
        $page->click("text=Accept All");
        $detailButtons = $page->locator('a.w-fit')->all();
        $urls = [];
        foreach ($detailButtons as $detailButton) {
            $url = $detailButton->getAttribute("href");
            $detailScrap = new ZScalerDetailScrap($url);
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
        return 'https://www.zscaler.com/careers/search';
    }
}
