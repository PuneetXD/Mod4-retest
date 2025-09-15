<?php

namespace Drupal\about_us_page\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;

/**
 * Controller for About Us page.
 */
class AboutUsController extends ControllerBase {

  public function render() {
    $config = $this->config('about_us_page.settings');

    $build = [
      '#type' => 'container',
      '#attributes' => ['class' => ['about-us-page']],
    ];

    // Leadership section.
    $leaders = $config->get('leaders') ?? [];
    if (!empty($leaders)) {
      $items = [];
      foreach ($leaders as $line) {
        [$name, $designation, $linkedin, $image] = array_pad(explode('|', $line), 4, '');
        $items[] = [
          '#markup' => "<div class='leader'>
            <img src='{$image}' alt='{$name}' style='width:80px;height:80px;'>
            <strong>{$name}</strong><br>
            {$designation}<br>
            <a href='{$linkedin}' target='_blank'>LinkedIn</a>
          </div>",
        ];
      }
      $build['leaders'] = [
        '#markup' => '<h2>Leadership</h2>',
      ];
      $build['leaders_list'] = [
        '#theme' => 'item_list',
        '#items' => $items,
      ];
    }

    // Best Anchor section.
    $best_anchor_id = $config->get('best_anchor');
    if ($best_anchor_id) {
      $anchor = Node::load($best_anchor_id);
      if ($anchor) {
        $build['best_anchor'] = [
          '#markup' => '<h2>Best Anchor of the Week</h2><p>' . $anchor->label() . '</p><p>' . ($anchor->body->value ?? '') . '</p>',
        ];

        // Load last 3 News by this anchor.
        $news_storage = \Drupal::entityTypeManager()->getStorage('node');
        $nids = $news_storage->getQuery()
          ->condition('type', 'news')
          ->condition('field_created_by_anchor', $anchor->id())
          ->sort('created', 'DESC')
          ->range(0, 3)
          ->accessCheck(FALSE)
          ->execute();

        if (!empty($nids)) {
          $news_nodes = $news_storage->loadMultiple($nids);
          $items = [];
          foreach ($news_nodes as $news) {
            $items[] = $news->toLink();
          }
          $build['latest_news'] = [
            '#theme' => 'item_list',
            '#title' => 'Latest 3 News',
            '#items' => $items,
          ];
        }
      }
    }

    return $build;
  }

}
