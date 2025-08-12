<?php

namespace App\Service\Companies\zspace;

use App\Service\Contract\ListPageContract;
use App\Service\DetailScrapService;
use PlaywrightPhp\Resources\Browser;
use PlaywrightPhp\Resources\Page;

class ZSpaceListScrap implements ListPageContract
{

    public function nextPage(?Page $page, string $html): string|null
    {
        return null;
    }

    public function onSuccess(?Browser $browser, ?Page $page, string $html): void
    {
        $page->click("text=Accept");
        $detailLinks = $page->getByText(" View on this website")->all();
        $urls = [];
        foreach ($detailLinks as $detailLink) {
            $detailLink->click();
            $urls[] = $page->url();
            $detailScrap = new ZSpaceDetailScrap($page->url());
            $newDetailPage  = $browser->newPage();
            (new DetailScrapService($newDetailPage, $detailScrap))->execute();
            $newDetailPage->close();
            $page->goBack();
            $page->waitForLoadState();
        }
        //TODO have or initiate detailer url scrap
    }


    private function getBaseUrl()
    {
        $urls = parse_url($this->scrapUrl());
        return $urls['scheme'] . '://' . $urls['host'];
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
        return 'https://zspace.com/careers';
    }
}
