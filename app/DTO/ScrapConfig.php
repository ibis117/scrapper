<?php

namespace App\DTO;

class ScrapConfig
{


    public string $consentSelector = '';
    public string $detailUrlSelector = '';
    public string $nextPageSelector = '';
    public string $detailContentSelector = '';

    public static function fromArray(array $array): self
    {
        $config = new self();
        $config->consentSelector = $array['consentSelector'];
        $config->detailUrlSelector = $array['detailUrlSelector'];
        $config->nextPageSelector = $array['nextPageSelector'];
        $config->detailContentSelector = $array['detailContentSelector'];
        return $config;
    }

    public function toArray():array
    {
        return [
            'consentSelector' => $this->consentSelector,
            'detailUrlSelector' => $this->detailUrlSelector,
            'nextPageSelector' => $this->nextPageSelector,
            'detailContentSelector' => $this->detailContentSelector,
        ];
    }


}
