<?php

declare(strict_types=1);

namespace Drupal\varbase_core\Command;

use Drupal\Core\File\FileSystemInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Moves merge request patches in the patches-file to local files.
 */
#[AsCommand(
  name: self::NAME,
  description: 'Download merge request patches to the local patches folder with a timestamp, and point the patches-file JSON at them.',
  aliases: ['var-ccupf'],
)]
final class CleanupPatchesFileCommand {

  public const string NAME = 'varbase:composer:cleanup:patches-file';

  public function __construct(
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Runs the command.
   */
  public function __invoke(OutputInterface $output): int {
    $root = MergeRequestPatches::projectRoot();
    $composer = json_decode((string) file_get_contents($root . '/composer.json'), TRUE);
    $patches_file = $composer['extra']['patches-file'] ?? NULL;
    if ($patches_file === NULL) {
      $output->writeln('No patches-file in the root composer.json file.');
      return Command::SUCCESS;
    }

    $data = json_decode((string) file_get_contents($root . '/' . $patches_file), TRUE);
    $patches = $data['patches'] ?? [];
    if (!(new MergeRequestPatches($this->fileSystem))->localize($patches, $root, $output)) {
      $output->writeln("No merge request patches were found in the $patches_file file.");
      return Command::SUCCESS;
    }

    $data['patches'] = $patches;
    if (file_put_contents($root . '/' . $patches_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) === FALSE) {
      $output->writeln("Unable to save $patches_file file");
      return Command::FAILURE;
    }
    $output->writeln("Completed the composer clean up of merge request patches in the $patches_file file.");
    return Command::SUCCESS;
  }

}
