<?php

namespace App\Service;

readonly class IndexDataDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public string $renderedTemplate,
    )
    {
    }
}
