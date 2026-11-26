<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NavigationGroup: string implements HasLabel
{
  case Management = 'management';
  case Settings = 'settings';

  public function getLabel(): string
  {
    return match ($this) {
      self::Management => 'Gerir',
      self::Settings => 'Configurações',
    };
  }
}
