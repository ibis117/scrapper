<?php

namespace App\Service\Contract;

use PlaywrightPhp\Resources\Browser;
use PlaywrightPhp\Resources\Page;

interface ListPageContract
{
    /**
     * Extracts the URL for the next page from the given HTML content or Page object
     */
    public function nextPage(?Page $page, string $html): string|null;

    /**
     * This method is called upon a successful page scrape. iF useHeadlessDriver is True
     * Gives Browser and Page object
     */
    public function onSuccess(?Browser $browser, ?Page $page, string $html): void;

    /**
     *  Handles errors that occur during the scraping process.
     *  This can be used for logging errors, sending notifications, or other error handling logic.
     */
    public function onError(string $message): void;

    /**
     * Determines whether to use a headless browser for scraping.
     */
    public function useHeadlessDriver(): bool;

    /**
     * Provides the initial URL to begin the scraping process.
     */
    public function scrapUrl(): string;

}
