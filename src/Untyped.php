<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts;

final class Untyped
{
    public function length(string $json): int
    {
        return strlen(json_decode($json, true));
    }
}
