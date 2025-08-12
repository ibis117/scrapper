<?php

namespace App\Service;

use App\Service\Contract\ListPageContract;
use Illuminate\Support\Facades\Http;
use PlaywrightPhp\Playwright;
use PlaywrightPhp\Resources\Browser;
use PlaywrightPhp\Resources\Page;

class ListScrapService
{

    private ListPageContract $contract;

    public function __construct(ListPageContract $contract)
    {
        $this->contract = $contract;
    }



    public function execute()
    {
        if ($this->contract->useHeadlessDriver()) {
            $this->initUsingHeadless();
        } else {
            $this->initUsingHttp();
        }
    }

    private function initUsingHttp()
    {
        $this->nagivateUrl($this->scrapUrl);
    }


    private function nagivateUrl(string $url)
    {
        $response = Http::get($url);
        if (!$response->successful()) {
            $this->contract->onError('Error on page scrap');
            return;
        }
        $this->contract->onSuccess(null, null, $response->getBody());
        $nextPage = $this->contract->nextPage(null, $response->getBody());
        if ($nextPage) {
            $this->nagivateUrl($nextPage);
        }
    }

    /**
     * Get instance of Browser
     */
    protected function getBrowser()
    {
        $playwright = new Playwright(); // launch playwright
        return $playwright->launch();
    }

    private function initUsingHeadless()
    {
        $browser = $this->getBrowser();
        $page = $browser->newPage();
        try {
            $this->nagivateHeadlessUrl($browser, $page, $this->contract->scrapUrl());
        } catch (\Exception $e) {
            $this->contract->onError('Error on page scrap');
        } finally {
            $browser->close();
        }
    }


    /**
     * Navigates to a specified URL, processes the page content, and recursively
     * continues to the next page if one is found.
     *
     * This function uses a headless browser to load the page, waits for the
     *  content to be ready, and then calls the onSuccess method from the
     *  ListPageContract. It then checks for a next page URL and, if found,
     *  calls itself recursively to continue scraping.
     */
    private function nagivateHeadlessUrl(Browser $browser,  $page, $url)
    {
        $page->goto($url, [
            'waitUntil' => 'networkidle'
        ]);
        $page->waitForLoadState();
        $this->contract->onSuccess($browser, $page, $page->content());

        $nextUrl = $this->contract->nextPage($page, $page->content());
        if ($nextUrl) {
            $this->nagivateHeadlessUrl($browser, $page, $nextUrl);
        }
    }

}
