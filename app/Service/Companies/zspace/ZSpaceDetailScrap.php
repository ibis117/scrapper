<?php

namespace App\Service\Companies\zspace;

use App\Service\Contract\DetailPageContract;
use PlaywrightPhp\Resources\Page;

class ZSpaceDetailScrap implements DetailPageContract
{

    private string $url;

    public function __construct(String $url)
    {

        $this->url = $url;
    }

    public function onSuccess(?Page $page, string $html): array
    {
        $detail = $page->locator('app-view-career')->first();
        $rawText = $detail->innerText();
        dd($rawText);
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
