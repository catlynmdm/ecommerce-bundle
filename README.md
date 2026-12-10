# Catlyn Ecommerce Bundle

[![CI](https://github.com/catlynmdm/ecommerce-bundle/actions/workflows/ci.yaml/badge.svg)](https://github.com/catlynmdm/ecommerce-bundle/actions/workflows/ci.yaml)
[![Packagist](https://img.shields.io/packagist/v/catlyn/ecommerce-bundle?include_prereleases)](https://packagist.org/packages/catlyn/ecommerce-bundle)
[![License: GPL v3](https://img.shields.io/badge/license-GPLv3-blue.svg)](LICENSE.md)

The e-commerce framework for [Catlyn](https://catlyn.io): product index and filters, carts, prices and
taxes, pricing rules and vouchers, checkout, payment and order management. Your product data stays in
Catlyn; the bundle gives you the building blocks for the shop on top of it.

It is based on the e-commerce framework of Pimcore 11, see [NOTICE.md](NOTICE.md).

## Requirements

| | Version |
| --- | --- |
| Catlyn | 1.0 or later |
| PHP | 8.4, 8.5 |
| Symfony | 7.4 |
| Database | MariaDB 11.4 or later, MySQL 8.4 or later |

## Install

```bash
composer require catlyn/ecommerce-bundle
bin/console catlyn:bundle:install CatlynEcommerceBundle
```

With the Catlyn Docker setup, run both commands with `docker compose exec php`.

The installer adds the order, voucher, tax class and filter definition classes, the field collections the
framework needs, its tables, translations and permissions. Your product and category classes are your
own: make them extend `Catlyn\EcommerceBundle\Model\AbstractProduct` and `AbstractCategory`, or implement
the interfaces. See [Installation](./doc/03_Installation/README.md).

## Configure

All settings live under the `catlyn_ecommerce` key, for example in `config/packages/ecommerce.yaml`:

```yaml
catlyn_ecommerce:
    index_service:
        tenants:
            default:
                attributes:
                    name: { type: varchar(255), locale: en }
                    price: { type: double }
    payment_manager:
        providers:
            test:
                provider_id: Catlyn\EcommerceBundle\PaymentManager\Payment\TestPayment
                profile: default
                profiles:
                    default: {}
    checkout_manager:
        tenants:
            _defaults:
                payment:
                    provider: test
```

`TestPayment` is a payment provider for development and demo shops: it moves no money and sends the
customer straight back to the `return_url` of the start payment request. Use a real provider in a live shop.

### Stripe

`StripeCheckout` sends the customer to a payment page hosted by Stripe and reads the result back from
Stripe's API when they return; the query string is never trusted. Keep the secret key in an environment
variable:

```yaml
catlyn_ecommerce:
    payment_manager:
        providers:
            stripe:
                provider_id: Catlyn\EcommerceBundle\PaymentManager\Payment\StripeCheckout
                profile: default
                profiles:
                    default:
                        secret_key: '%env(STRIPE_SECRET_KEY)%'
                        # payment_method_types: [card]   # default: what the Stripe dashboard allows
                        # submit_message: 'Test mode: use card 4242 4242 4242 4242'   # shown above the pay button
```

Start the payment with a `return_url`, as for `TestPayment`. The payment is captured right away, so the
order is committed as paid; `executeCredit()` refunds through Stripe. Use a `sk_test_…` key and
[Stripe's test cards](https://docs.stripe.com/testing) until the shop goes live.

The full reference is in [Configuration](./doc/04_Configuration/README.md); `bin/console config:dump-reference catlyn_ecommerce`
prints every option.

## Coming from Pimcore

Code written for `pimcore/ecommerce-framework-bundle` 1.x keeps working:

- **Class names:** `Pimcore\Bundle\EcommerceFrameworkBundle\*` classes and interfaces are aliases of their
  `Catlyn\EcommerceBundle\*` counterparts, loaded on first use (`compat/aliases.php`). `instanceof` checks
  and type hints work with either name. Switch to the new names when you touch the code; a search and replace
  of `Pimcore\Bundle\EcommerceFrameworkBundle` with `Catlyn\EcommerceBundle` is enough.
- **Configuration:** settings under `pimcore_ecommerce_framework` are read as `catlyn_ecommerce`, with a
  deprecation notice. Rename the key.
- **Templates:** `@PimcoreEcommerceFramework/...` still finds the bundle's templates; the new name is
  `@CatlynEcommerce/...`.
- **Database:** table names (`ecommerceframework_*`) and the installed classes are unchanged, so existing
  carts, orders, vouchers and pricing rules stay where they are.

Changed on purpose:

- **Other Pimcore names:** Catlyn itself renamed `Pimcore\` to `Catlyn\`. Code using
  `Pimcore\Model\...` or other core classes needs that rename too, see the Catlyn upgrade notes.
- **Service ids and events:** names that started with `pimcore_ecommerce` or `pimcore.ecommerce` now start
  with `catlyn_ecommerce` and `catlyn.ecommerce`.
- **Personalization:** the `TargetGroup` pricing condition is gone, together with the dependency on
  `pimcore/personalization-bundle`.
- **Google Analytics:** the Universal Analytics trackers (`Ecommerce`, `EnhancedEcommerce`,
  `UniversalEcommerce`) are gone; Google switched Universal Analytics off. The Tag Manager tracker stays:
  print its `dataLayer` with `{{ catlyn_ecommerce_tracking_codes() }}` in your layout's `<head>`.
- **Elasticsearch and OpenSearch:** `es_client_name` and `opensearch_client_name` take the service id of a
  client you define, see [Elasticsearch](./doc/05_Index_Service/01_Product_Index_Configuration/07_Elastic_Search/01_Configuration_Details.md).

## Demo store

A demo store built on this bundle, with products, variants, cart, checkout with a test payment provider and
order confirmation, is maintained separately. Ask us at [catlyn.io](https://catlyn.io) for a walkthrough.

## Why Catlyn E-Commerce Framework
The e-commerce environment has fundamentally changed and e-commerce projects often face new challenges like: 
 - **complex product structures:** lots of data attributes, complex product relations, configurable product systems, 
    different sources for products
 - **complex pricing structures:** product dependent price sources, tier pricing, pricing matrices, individual pricing 
   rules, integration of remote pricing services
 - **complex availability calculations**
 - **thousands customer groups with:** customer group specific prices, customer group specific assortments
 - **individual checkouts:** individual integration of backend systems, integration of multi-channel processes into 
   checkout workflow
 - **individual design**
 - **highly agile projects with changing requirements:** 'fail fast', fast changing environments and requirements
 - etc. 
 
We think for these challenges a default shop system that pops out of a box, that has a fixed product data model, fixed 
workflows, a template based frontend and needs to be connected and integrated with other systems via interfaces 
is not the tool to go for. 

We think for these challenges you need...
- a **framework for developers** to build **outstanding e-commerce solutions for customers**,
- with a native integration into Catlyn,
- with a component based architecture
- and a strict separation between backend functionality and frontend presentation. 

That is the idea behind the E-Commerce Framework of Catlyn. Like Catlyn itself, it is not a ready made system,
it is a set of tools and functionality to help building e-commerce applications really fast and flexible. 

 
## Provided Functionality in a Nutshell 
- Tools for indexing, listing, searching and filtering products 
- Implementations of carts, wish lists, comparison lists, etc.
- Concepts for flexible and complex pricing, taxes and availability functionality 
- Functionality and tools for implementing checkout processes
- Pricing Rules and Vouchers
- Tools for working with and managing Orders
- Concepts for setting up multi tenant and multi shop solutions



## Documentation
 
Following aspects are short-cuts into the documentation for start working with the E-Commerce Framework: 

- [Architecture Overview](./doc/01_Architecture_Overview.md)
- [Installation](./doc/03_Installation/README.md) and [Configuration](./doc/04_Configuration/README.md)
- [Indexing and Listing Products](./doc/05_Index_Service/README.md)
- [Filtering Products](./doc/07_Filter_Service/README.md)
- [Working with Prices](./doc/09_Working_with_Prices/README.md)
- [Working with Carts](./doc/11_Cart_Manager.md)
- [Setting up Checkouts](./doc/13_Checkout_Manager/README.md)
- [Integrating Payment Functionality](./doc/15_Payment/README.md)
- [Working with Orders](./doc/17_Order_Manager/README.md)
- [Tracking Manager](./doc/19_Tracking_Manager.md)
- [Events](./doc/20_Event_API_and_Event_Manager.md)

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Security issues: see [SECURITY.md](SECURITY.md).

## License

GNU General Public License version 3, see [LICENSE.md](LICENSE.md) and [NOTICE.md](NOTICE.md).
