# Notice

`catlyn/ecommerce-bundle` is a modified version ("fork") of `pimcore/ecommerce-framework-bundle` at tag
v1.3.5 (https://github.com/pimcore/ecommerce-framework-bundle/tree/v1.3.5), the last release of the 1.x
line. That release is available under the GNU General Public License version 3 or the Pimcore Commercial
License. Catlyn uses it under, and distributes it only under, the GNU General Public License version 3.
The Pimcore Commercial License does not apply. No code from later releases under other licenses is used.

The per-file source headers were consolidated into a Catlyn GPLv3 header that refers to LICENSE.md and
this file; the copyright and trademark notices of the original work are in LICENSE.md. The full history of
the original project up to v1.3.5 is part of this repository.

## Modifications

Made by the Catlyn contributors, December 2026; see the git history for every change:

- Renamed the package to `catlyn/ecommerce-bundle`, the namespace to `Catlyn\EcommerceBundle`, the bundle
  class to `CatlynEcommerceBundle`, the configuration key to `catlyn_ecommerce`, and Pimcore in service
  ids, routes, translations, JavaScript namespaces, CSS classes and UI text to Catlyn.
- Added a compatibility layer for the old class names and configuration key (`compat/aliases.php`,
  `LegacyConfigExtension`).
- Moved to PHP 8.4, Symfony 7.4, Doctrine DBAL 4 and PHPStan 2, on top of Catlyn 1.
- Removed the dependencies on `pimcore/personalization-bundle` and `pimcore/google-marketing-bundle`, the
  target group pricing condition and the Universal Analytics trackers.
- Removed the screenshots, payment provider logos and other images of the original documentation and
  admin UI.

## Third-party code

- `src/Resources/public/css/pricing.css` contains the condition bracket styles of
  `pimcore/personalization-bundle` v1.1.1, GPLv3 (copyright: see LICENSE.md).
- `src/Resources/public/vendor` contains third-party libraries under their own licenses (Bootstrap 4,
  Chart.js, flatpickr, Font Awesome Free, all MIT or SIL OFL licensed) and the FINDOLOGIC export schema;
  see the license headers of the files.
