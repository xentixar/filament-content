<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Filament\Actions\Action;
use Xentixar\FilamentContent\Filament\StandardActions;

trait HasIconFormActions
{
    protected function getCancelFormAction(): Action
    {
        return StandardActions::cancel(parent::getCancelFormAction());
    }
}
