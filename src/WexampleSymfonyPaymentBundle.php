<?php

namespace Wexample\SymfonyPayment;

use Wexample\SymfonyHelpers\Class\AbstractBundle;
use Wexample\SymfonyHelpers\Interface\LoaderBundleInterface;
use Wexample\SymfonyPseudocode\Interface\PseudocodeBundleInterface;

/**
 * Its entities — a payment and its refunds — are exported to TypeScript from
 * the application installing it, and land in its assets: the generated
 * classes and repositories every app registers on its API client.
 */
class WexampleSymfonyPaymentBundle extends AbstractBundle implements LoaderBundleInterface, PseudocodeBundleInterface
{
    public static function getPseudocodeSourcePaths(): array
    {
        return [__DIR__.'/'];
    }
}
