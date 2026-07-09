<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Filament\Actions\Action;
use Xentixar\FilamentContent\Filament\StandardActions;

trait HasIconCreateFormActions
{
    use HasIconFormActions;

    protected function getCreateFormAction(): Action
    {
        return StandardActions::add(parent::getCreateFormAction());
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return StandardActions::createAnother(parent::getCreateAnotherFormAction());
    }
}
