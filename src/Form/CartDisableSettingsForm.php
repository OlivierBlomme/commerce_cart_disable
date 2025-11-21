<?php

namespace Drupal\commerce_cart_disable\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\commerce_product\Entity\ProductType;

/**
 * Configure Commerce Cart Disable settings for this site.
 */
class CartDisableSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'commerce_cart_disable_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['commerce_cart_disable.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('commerce_cart_disable.settings');

    $form['description'] = [
      '#type' => 'markup',
      '#markup' => $this->t('<p>Select the product types for which the add to cart functionality should be disabled. When a product type is checked, users will not be able to add products of that type to their cart.</p>'),
    ];

    // Load all available product types.
    $product_types = ProductType::loadMultiple();
    $product_type_options = [];

    foreach ($product_types as $product_type) {
      $product_type_options[$product_type->id()] = $product_type->label();
    }

    // Show a message if no product types are available.
    if (empty($product_type_options)) {
      $form['no_types'] = [
        '#type' => 'markup',
        '#markup' => $this->t('<p><em>No product types are currently available. Please create product types first.</em></p>'),
      ];

      return parent::buildForm($form, $form_state);
    }

    // Create checkboxes for each product type.
    $form['disabled_product_types'] = [
      '#type' => 'checkboxes',
      '#title' => $this->t('Disabled product types'),
      '#description' => $this->t('Select which product types should have their add to cart functionality disabled.'),
      '#options' => $product_type_options,
      '#default_value' => $config->get('disabled_product_types') ?: [],
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Filter out unchecked values (those with value 0).
    $disabled_types = array_filter($form_state->getValue('disabled_product_types'));

    $this->config('commerce_cart_disable.settings')
      ->set('disabled_product_types', $disabled_types)
      ->save();

    parent::submitForm($form, $form_state);
  }

}
