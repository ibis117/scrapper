<?php

namespace App\Service\Companies\shared;

use App\Service\Contract\DetailPageContract;
use PlaywrightPhp\Resources\Page;

class SharedDetailScrap implements DetailPageContract
{

    private string $url;
    private string $selector;

    public function __construct(String $url, string $selector)
    {

        $this->url = $url;
        $this->selector = $selector;
    }

    public function onSuccess(?Page $page, string $html): array
    {
        $rawText = $page->locator($this->selector)->innerText();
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
