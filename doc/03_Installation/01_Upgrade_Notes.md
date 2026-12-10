# Upgrade Notes

#### Catlyn 1.0.0
- Coming from `pimcore/ecommerce-framework-bundle` 1.x: see "Coming from Pimcore" in the [README](../../README.md).

#### v1.2.1
- Removed the package "rybakit/twig-deferred-extension". If you extend the twig layout from the E-Commerce Framework, 
  please check if custom CSS/JS code added by `catlyn_head_script` and `catlyn_head_link` is still working. 
