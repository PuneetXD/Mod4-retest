<?php

namespace Drupal\about_us_page\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure About Us settings.
 */
class AboutUsSettingsForm extends ConfigFormBase {

  /**
   *
   */
  protected function getEditableConfigNames() {
    return ['about_us_page.settings'];
  }

  /**
   *
   */
  public function getFormId() {
    return 'about_us_page_settings_form';
  }

  /**
   *
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('about_us_page.settings');

    $form['leaders'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Leaders'),
      '#description' => $this->t('Enter one leader per line in format: Name | Designation | LinkedIn | Image URL'),
      '#default_value' => implode("\n", $config->get('leaders') ?? []),
    ];

    $form['best_anchor'] = [
      '#type' => 'entity_autocomplete',
      '#title' => $this->t('Best Anchor'),
      '#target_type' => 'node',
      '#selection_settings' => ['target_bundles' => ['news_anchor']],
      '#default_value' => $config->get('best_anchor') ? \Drupal::entityTypeManager()->getStorage('node')->load($config->get('best_anchor')) : NULL,
      '#description' => $this->t('Select the best anchor of the week.'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   *
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    parent::submitForm($form, $form_state);

    $leaders_input = array_filter(array_map('trim', explode("\n", $form_state->getValue('leaders'))));

    $this->config('about_us_page.settings')
      ->set('leaders', $leaders_input)
      ->set('best_anchor', $form_state->getValue('best_anchor'))
      ->save();
  }

}
