<?php

declare(strict_types=1);

namespace Drupal\varbase_core\Command;

use Composer\InstalledVersions;
use Drupal\Core\File\FileSystemInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Downloads merge request patches to local, dated patch files.
 */
final class MergeRequestPatches {

  public function __construct(
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Returns the Composer project root.
   */
  public static function projectRoot(): string {
    return InstalledVersions::getRootPackage()['install_path'];
  }

  /**
   * Replaces merge request patch links with local patch files.
   *
   * @param array $patches
   *   Patches keyed by package name, then by patch title.
   * @param string $root
   *   The Composer project root.
   * @param \Symfony\Component\Console\Output\OutputInterface $output
   *   The output.
   *
   * @return bool
   *   TRUE when at least one merge request patch was found.
   */
  public function localize(array &$patches, string $root, OutputInterface $output): bool {
    $found = FALSE;
    $patches_directory = $root . '/patches';
    foreach ($patches as $package_name => &$package_patches) {
      foreach ($package_patches as $title => $link) {
        if (!str_contains($link, '/-/merge_requests/')) {
          continue;
        }
        $found = TRUE;

        $patch = @file_get_contents($link);
        if ($patch === FALSE) {
          $output->writeln("Unable to retrieve patch $link");
          continue;
        }

        $package = $package_name === 'drupal/core' ? 'drupal-core' : str_replace('drupal/', '', $package_name);
        $issue_id = preg_match('/#(\d+)/', (string) $title, $m) ? $m[1] . '--' : '';
        if ($issue_id === '') {
          $output->writeln("Unable to retrieve the issue ID from \"$title\" in the $package_name patches.");
        }
        $mr_id = preg_match('/(\d+)/', explode('/-/merge_requests/', $link)[1], $m) ? 'mr-' . $m[1] : 'mr';
        $file_name = $package . '--' . date('Y-m-d') . '--' . $issue_id . $mr_id . '.patch';

        $this->fileSystem->prepareDirectory($patches_directory, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
        if (file_put_contents($patches_directory . '/' . $file_name, $patch) === FALSE) {
          $output->writeln("Unable to save patch file $file_name");
          continue;
        }
        $package_patches[$title] = './patches/' . $file_name;
        $output->writeln("Processed the patch for \"$title\" for the $package_name package");
        $output->writeln("From: $link");
        $output->writeln("To: ./patches/$file_name");
        $output->writeln('--------------------------------------------');
      }
    }
    return $found;
  }

}
