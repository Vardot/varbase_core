<?php

declare(strict_types=1);

namespace Drupal\varbase_core\Command;

use Drupal\Core\StringTranslation\StringTranslationTrait;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Vardot\Installer\ModuleInstallerFactory;

/**
 * Removes permissions that no module provides anymore.
 */
#[AsCommand(
  name: self::NAME,
  description: 'Remove non-existent permissions, to be used for upgrades with missing static and dynamic permissions.',
  aliases: ['rnep'],
)]
final class RemoveNonExistentPermissionsCommand {

  use StringTranslationTrait;

  public const string NAME = 'varbase:remove-non-existent-permissions';

  /**
   * Runs the command.
   */
  public function __invoke(OutputInterface $output): int {
    $message = ModuleInstallerFactory::removeNoneExistentPermissions();
    if (is_string($message)) {
      $output->writeln($message);
    }
    $output->writeln((string) $this->t('Removed non-existent permissions.'));
    return Command::SUCCESS;
  }

}
