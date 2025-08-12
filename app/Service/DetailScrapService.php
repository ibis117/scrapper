<?php

namespace App\Service;

use App\Service\Contract\DetailPageContract;
use App\Service\Contract\ListPageContract;
use Illuminate\Support\Facades\Http;
use PlaywrightPhp\Playwright;
use PlaywrightPhp\Resources\Page;

class DetailScrapService
{

    private DetailPageContract $contract;
    private ?Page $page;


    public function __construct(?Page $page, DetailPageContract $contract)
    {
        $this->contract = $contract;
        $this->page = $page;
    }



    public function execute()
    {

        if ($this->contract->useHeadlessDriver()) {
            $this->initUsingHeadless();
        } else {
            $this->initUsingHttp();
        }
    }

    private function initUsingHttp(): array
    {
        $response = Http::get($this->contract->scrapUrl());
        if (!$response->successful()) {
            $this->contract->onError('Error on page scrap');
            return [];
        }
        return $this->contract->onSuccess(null, $response->getBody());


    }

    private function initUsingHeadless(): array
    {
        try {
            $page = $this->page;
            return $this->nagivateUrl($page, $this->contract->scrapUrl());
        } catch (\Exception $e) {
            $this->contract->onError('Error on page scrap');
            return [];
        }
    }

    private function nagivateUrl(Page $page, $url)
    {
        $page->goto($url, [
            'waitUntil' => 'networkidle'
        ]);
        $page->waitForLoadState();
        return $this->contract->onSuccess($page, $page->content());
    }

}
