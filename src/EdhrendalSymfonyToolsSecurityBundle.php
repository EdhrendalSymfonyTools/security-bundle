<?php

declare(strict_types=1);

namespace EdhrendalSymfonyTools\SecurityBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class EdhrendalSymfonyToolsSecurityBundle extends Bundle
{
    public function __construct()
    {
        $this->path = dirname(__DIR__);
    }
}
