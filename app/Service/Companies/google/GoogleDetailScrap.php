<?php

namespace App\Service\Companies\google;

use App\Service\Contract\DetailPageContract;
use PhpParser\Node\Scalar\String_;
use PlaywrightPhp\Resources\Page;

class GoogleDetailScrap implements DetailPageContract
{

    private string $url;

    public function __construct(String $url)
    {

        $this->url = $url;
    }

    public function onSuccess(?Page $page, string $html): array
    {
        $rawText = $page->locator('main.SxL7od')->innerText();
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
