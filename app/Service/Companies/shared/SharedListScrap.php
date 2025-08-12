<?php

namespace App\Service\Companies\shared;

use App\DTO\ScrapConfig;
use App\Service\Companies\google\GoogleDetailScrap;
use App\Service\Contract\ListPageContract;
use App\Service\DetailScrapService;

class SharedListScrap implements ListPageContract
{

    protected ScrapConfig $config;
    protected string $url;

    public function __construct(ScrapConfig $config, ?string $url)
    {
        $this->config = $config;
        $this->url = $url;
    }

    public function nextPage(?\PlaywrightPhp\Resources\Page $page, string $html): string|null
    {
//        $nextPage = $page->getByRole("link", [
//            "name" => "Go to next page"
//        ])->first();

        $nextPage = $page->locator($this->config->nextPageSelector);

        if ($nextPage->count() == 0) {
            return null;
        }
        $nextPage->click();
        $url = $page->url();
        $page->goBack();
        return $url;
    }

    public function onSuccess(?\PlaywrightPhp\Resources\Browser $browser, ?\PlaywrightPhp\Resources\Page $page, string $html): void
    {
        if ($this->config->consentSelector) {
            $page->locator($this->config->consentSelector)->first();
        }
        $detailButtons = $page->locator($this->config->detailUrlSelector)->all();
        foreach ($detailButtons as $detailButton) {
            $detailButton->click();
            $detailScrap = new SharedDetailScrap($page->url(), $this->config->detailContentSelector);
            $newDetailPage  = $browser->newPage();
            (new DetailScrapService($newDetailPage, $detailScrap))->execute();
            $newDetailPage->close();
            $page->goBack();
            $page->waitForLoadState();
        }
    }

    public function onError(string $message): void
    {
        // TODO: Implement onError() method.
    }

    public function useHeadlessDriver(): bool
    {
        return true;
    }

    public function scrapUrl(): string
    {
        return $this->url;
    }
}
