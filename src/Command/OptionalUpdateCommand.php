<?php

declare(strict_types=1);

namespace Drupal\varbase_core\Command;

use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Applies an optional update function from a module install file.
 */
#[AsCommand(
  name: self::NAME,
  description: 'Apply an (optional) update hook (function) from a module install file.',
  aliases: ['varbase-up'],
  usages: ['varbase_core varbase_core_optional_update_8601'],
)]
final class OptionalUpdateCommand {

  use StringTranslationTrait;

  public const string NAME = 'varbase:optional-update';

  public function __construct(
    private readonly ModuleHandlerInterface $moduleHandler,
  ) {}

  /**
   * Runs the command.
   */
  public function __invoke(
    OutputInterface $output,
    #[Argument(description: 'The module machine name.')] string $module = '',
    #[Argument(description: 'The optional update function, for example varbase_core_optional_update_8601.')] string $update_hook = '',
    #[Option(description: 'Force the update.')] bool $force = FALSE,
  ): int {
    if ($module === '' || $update_hook === '') {
      $output->writeln((string) $this->t('Please provide a module name and an update hook. Example: varbase-up <module> <update_hook>'));
      return Command::INVALID;
    }

    $this->moduleHandler->loadInclude($module, 'install');
    if (!function_exists($update_hook)) {
      $output->writeln((string) $this->t("Couldn't find an update hook: @update_hook. Please verify the update hook name.", ['@update_hook' => $update_hook]));
      return Command::FAILURE;
    }

    call_user_func($update_hook, $force);
    return Command::SUCCESS;
  }

}
