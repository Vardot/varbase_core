<?php

declare(strict_types=1);

namespace Drupal\varbase_core\Command;

use Drupal\Core\DependencyInjection\ClassResolverInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Vardot\Entity\EntityDefinitionUpdateManager;

/**
 * Applies pending entity type and field definition updates.
 */
#[AsCommand(
  name: self::NAME,
  description: 'Entity updates to clear up any mismatched entity and/or field definitions.',
  aliases: ['edupdb'],
)]
final class EntityUpdateCommand {

  use StringTranslationTrait;

  public const string NAME = 'varbase:entity-update';

  public function __construct(
    private readonly ClassResolverInterface $classResolver,
  ) {}

  /**
   * Runs the command.
   */
  public function __invoke(OutputInterface $output): int {
    $message = $this->classResolver
      ->getInstanceFromDefinition(EntityDefinitionUpdateManager::class)
      ->applyUpdates();
    if (is_string($message)) {
      $output->writeln($message);
    }
    $output->writeln((string) $this->t('Applied entity updates for mismatched entity and/or field definitions.'));
    return Command::SUCCESS;
  }

}
