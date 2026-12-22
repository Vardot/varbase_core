<?php

declare(strict_types=1);

namespace Drupal\varbase_core\Command;

use Drupal\Core\File\FileSystemInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Moves merge request patches in the root composer.json to local files.
 */
#[AsCommand(
  name: self::NAME,
  description: 'Download merge request patches to the local patches folder with a timestamp, and point the root composer.json at them.',
  aliases: ['var-ccup'],
)]
final class CleanupPatchesCommand {

  public const string NAME = 'varbase:composer:cleanup:patches';

  public function __construct(
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Runs the command.
   */
  public function __invoke(OutputInterface $output): int {
    $root = MergeRequestPatches::projectRoot();
    $composer = json_decode((string) file_get_contents($root . '/composer.json'), TRUE);
    $patches = $composer['extra']['patches'] ?? [];

    if (!(new MergeRequestPatches($this->fileSystem))->localize($patches, $root, $output)) {
      $output->writeln('No merge request patches were found in the root composer.json file.');
      return Command::SUCCESS;
    }

    $composer['extra']['patches'] = $patches;
    if (file_put_contents($root . '/composer.json', json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) === FALSE) {
      $output->writeln('Unable to save composer.json file');
      return Command::FAILURE;
    }
    $output->writeln('Completed the composer clean up of merge request patches in the root composer.json file.');
    return Command::SUCCESS;
  }

}
