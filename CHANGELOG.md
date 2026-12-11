# Changelog

All notable changes to `catlyn/ecommerce-bundle`. The versions before 1.0.0 are those of
`pimcore/ecommerce-framework-bundle`, see its own release notes.

## 1.0.3 LTS

- Works with strict SQL mode, which Catlyn uses since 1.0.3: saving a new pricing rule or a new database cart
  failed with "Field 'prio' doesn't have a default value" (or `userid`, `creationDateTimestamp`). New rules
  and carts are now inserted with all their columns.

## 1.0.2 LTS

- Security: pricing rules, session carts, mockup cache entries and index queue items no longer restore
  arbitrary PHP classes when unserialized (PHP object injection). Only these are restored:
  - pricing rule conditions and actions: classes implementing `ConditionInterface` or `ActionInterface`
    and the classes configured under `pricing_manager.conditions` / `actions`;
  - session carts: classes implementing `CartInterface` or `CartItemInterface`, subclasses of
    `AbstractCartCheckoutData` and the configured cart classes;
  - mockups: `DefaultMockup` and its subclasses;
  - in all three: `stdClass`, `DateTime`, `DateTimeImmutable`, `DateTimeZone`, `DateInterval`, Carbon and
    `Decimal`, plus anything listed in the new `unserialize_allowed_classes` option.
  Rule labels and descriptions restore no objects; index queue items are passed as JSON.
- A pricing rule whose stored conditions or actions hold another class is disabled and logged; saving it in
  the admin again makes it usable. Such a session cart is dropped, such a mockup is rebuilt.
- Existing rules, carts and caches stay readable, also with the old `Pimcore\Bundle\EcommerceFrameworkBundle`
  class names.
- The Composer license id is now `GPL-3.0-only`, matching LICENSE.md.

## 1.0.1 LTS

- LICENSE.md is now the Catlyn license: GPLv3 only, with the copyright and trademark notices of the
  original work. Those notices appear only there.
- The per-file source headers were consolidated into one Catlyn GPLv3 header, as in Catlyn itself.
- No code changes.

## 1.0.0 LTS

First stable release, for Catlyn 1.0. It contains everything from the betas below.

- Requires Catlyn `^1.0` (stable).

## 1.0.0-beta.3

- `StripeCheckout`: `submit_message` option, a text shown above Stripe's pay button.

## 1.0.0-beta.2

- New: `StripeCheckout`, a payment provider for Stripe Checkout (hosted payment page, refunds).
- Requires `symfony/http-client`.
- Fixed: PHP 8.4 deprecation for the dynamic properties of start payment requests.

## 1.0.0-beta.1

First release as the Catlyn Ecommerce Bundle, based on `pimcore/ecommerce-framework-bundle` v1.3.5.

- Package `catlyn/ecommerce-bundle`, namespace `Catlyn\EcommerceBundle`, configuration key `catlyn_ecommerce`.
- Old class names and the old configuration key still work, see "Coming from Pimcore" in the README.
- Requires Catlyn 1, PHP 8.4 or later, Symfony 7.4 and Doctrine DBAL 4.
- Removed: the target group pricing condition, the Universal Analytics trackers and the dependencies on the
  personalization and Google marketing bundles.
- New: `TestPayment`, a payment provider for development and demo shops.
- Payment providers no longer need a `PaymentProvider<Name>` brick on the order; without one their
  authorization data is simply not stored there.
- New: `catlyn_ecommerce_tracking_codes()` Twig function for the Tag Manager tracker.
- Elasticsearch and OpenSearch tenants take the service id of a client (`es_client_name`,
  `opensearch_client_name`).
- Fixed: order listing joins, filter type rendering and transactional index updates on Symfony 7 and DBAL 4.
