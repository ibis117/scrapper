<?php

use App\Service\Companies\google\GoogleListScrap;
use App\Service\Companies\zscaler\ZScalerListScrap;
use App\Service\Companies\zspace\ZSpaceDetailScrap;
use App\Service\Companies\zspace\ZSpaceListScrap;
use App\Service\DetailScrapService;
use App\Service\ListScrapService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use PlaywrightPhp\Playwright;
use PlaywrightPhp\Resources\PageWaitForSelectorOptions;
use Symfony\Component\DomCrawler\Crawler;

Route::get('/', function () {
    return view('welcome');
});
