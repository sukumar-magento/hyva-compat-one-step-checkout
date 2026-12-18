<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatOneStepCheckout\Plugin;

use Hyva\ThemeFallback\Config\ThemeFallback;

/**
 * Renders the One Step Checkout page with the Hyvä theme fallback (Luma by default).
 *
 * The checkout ships its own Alpine.js build and a RequireJS bridge that runs the native payment
 * renderers of third-party gateways. Like Hyvä's own Luma checkout, it runs unchanged in the
 * fallback theme. "/checkout" is forwarded to this route by the base module, so the route is
 * added to the fallback URL list next to the ones configured by the merchant.
 */
class AddCheckoutToThemeFallback
{
    /**
     * Route name (routes.xml id) of the One Step Checkout page.
     */
    private const OSC_ROUTE = 'mage2expert_osc';

    /**
     * Append the One Step Checkout route to the configured fallback URL list.
     *
     * @param ThemeFallback $subject
     * @param array $result
     * @return array
     */
    public function afterGetListPartOfUrl(ThemeFallback $subject, array $result): array
    {
        if (!in_array(self::OSC_ROUTE, $result, true)) {
            $result[] = self::OSC_ROUTE;
        }

        return $result;
    }
}
