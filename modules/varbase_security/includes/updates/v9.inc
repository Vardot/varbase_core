<?php

/**
 * @file
 * Contains varbase_security_update_9###(s) hook updates.
 */

/**
 * Issue #3332656: Remove the hook implementation.
 *
 * That unset password_policy_status key, and
 * Add show_policy_table: false to the configuration of the default policy.
 */
function varbase_security_update_90005() {

  // Given that the Password Policy was enabled.
  if (\Drupal::moduleHandler()->moduleExists('password_policy')) {
    $password_policy_default_policy = \Drupal::service('config.factory')->getEditable('password_policy.password_policy.default_policy');
    $password_policy_default_policy->set('show_policy_table', FALSE)->save(TRUE);
  }

}
