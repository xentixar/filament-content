<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Filament\Actions\Action;
use Xentixar\FilamentContent\Filament\StandardActions;

trait HasIconEditFormActions
{
    use HasIconFormActions;

    protected function getSaveFormAction(): Action
    {
        return StandardActions::save(parent::getSaveFormAction());
    }
}
