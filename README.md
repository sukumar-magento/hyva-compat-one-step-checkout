# Mage2Expert One Step Checkout – Hyvä Compatibility

Makes [Mage2Expert One Step Checkout](https://magentoexpert.co.in/extensions/one-step-checkout.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: the one-page layout, address autocomplete, shipping and
payment steps, coupons, gift wrap, delivery date, order comment, newsletter, custom fields, the success page
summary and admin settings.

One Step Checkout ships its own Alpine.js build and a RequireJS bridge that runs the native payment renderers
of third-party gateways. Without this module, on a Hyvä store view the checkout renders inside the Hyvä layout
with two Alpine.js instances, so lists are duplicated and scripts fail.

This module renders the checkout with the Hyvä theme fallback (Luma by default) – the same mechanism Hyvä
uses for its Luma checkout – so the checkout and all payment methods run exactly as on a Luma store. The cart
and the order success page stay on Hyvä.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert One Step Checkout](https://magentoexpert.co.in/extensions/one-step-checkout.html) (`mage2expert/module-one-step-checkout`) 1.x
- Hyvä Theme with `hyva-themes/magento2-theme-fallback` (installed with Hyvä's Luma checkout) and
  `hyva-themes/magento2-compat-module-fallback`
- Static content of the fallback theme (`Magento/luma` by default) deployed for your locales

## Installation

```bash
composer require mage2expert/hyva-compat-one-step-checkout
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento cache:flush
```

Rebuild your Hyvä theme styles so the success page summary styles are included:

```bash
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
```

In production mode, make sure the fallback theme's static files are deployed, for example
`bin/magento setup:static-content:deploy -t Magento/luma <locales>`.

## What it supports on Hyvä

- `/checkout` and `/onestepcheckout` on Hyvä store views, with every One Step Checkout feature and payment
  method the base module supports
- Order summary (items, totals, addresses, shipping and payment method) on the Hyvä order success page
- Uses the fallback theme set in **Stores → Configuration → Hyvä Themes → Theme Fallback**
  (theme fallback must be enabled there; it is enabled by default)
- Your own fallback URL list is kept; the One Step Checkout route is added to it

## How it works

A plugin adds the One Step Checkout route (`mage2expert_osc`) to Hyvä's theme fallback URL list. The base
module forwards `/checkout` to that route, so the whole checkout is switched to the fallback theme. Luma
store views are not affected. A small Tailwind stylesheet styles the order summary table on the Hyvä success
page.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
