<?php

namespace App\Service\Contract;

use PlaywrightPhp\Resources\Page;

interface DetailPageContract
{

    /**
     * Handles successful html content scrape
     * And save or formatted the detail job data
     */
    public function onSuccess(?Page $page, string $html): array;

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
