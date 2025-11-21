# Commerce Cart Disable

A simple Drupal Commerce module that allows you to disable the "Add to Cart" functionality for specific product types.

## Features

- Selectively disable add to cart forms per product type
- Clean UI - hides both quantity field and submit button when disabled
- Easy configuration through admin interface
- Works with all Commerce product variations

## Use Cases

- Display products for informational purposes only
- Create product catalogs without purchasing capability
- Disable purchasing for specific product categories (e.g., discontinued items, samples, special order items)
- Show pricing without allowing immediate purchase

## Installation
```bash
composer require jolux/commerce_cart_disable
drush en commerce_cart_disable -y
```

Or install manually:
1. Download/clone this module to `modules/custom/commerce_cart_disable`
2. Enable: `drush en commerce_cart_disable -y`

## Configuration

1. Navigate to: **Commerce** → **Configuration** → **Cart Disable Settings**
   
   Or go directly to: `/admin/commerce/config/cart-disable`

2. Check the product types for which you want to disable add to cart functionality

3. Save configuration

## How it works

When a product type is configured to be disabled:
- The quantity field is hidden
- The "Add to cart" button is hidden
- Product display pages remain fully functional for browsing

The module uses `hook_form_alter()` to intercept add to cart forms and hide the relevant form elements based on the product type configuration.

## Requirements

- Drupal: ^10 || ^11
- PHP: ^8.1
- [Drupal Commerce](https://www.drupal.org/project/commerce) ^2.0
- Commerce Cart (submodule of Commerce)
- Commerce Product (submodule of Commerce)

## Permissions

The module adds a permission:
- **Administer cart disable settings** - Access to configure which product types have cart disabled

Grant this permission to roles that should be able to configure the module (typically Site Administrators).

## Maintainers

- Olivier Blomme - [Jolux Web Design](https://jolux.be)

## License

GPL-2.0-or-later