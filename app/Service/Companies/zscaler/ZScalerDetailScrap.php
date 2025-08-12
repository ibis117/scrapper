<?php

namespace App\Service\Companies\zscaler;

use App\Service\Contract\DetailPageContract;
use PlaywrightPhp\Resources\Page;

class ZScalerDetailScrap implements DetailPageContract
{

    private string $url;

    public function __construct(String $url)
    {

        $this->url = $url;
    }

    public function onSuccess(?Page $page, string $html): array
    {
        $rawText = $page->locator('main > div > div:nth-child(2)')->innerText();
        dd($rawText);
        return [];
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
