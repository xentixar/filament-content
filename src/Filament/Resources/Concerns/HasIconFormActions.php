<?php

namespace Xentixar\FilamentContent\Filament\Resources\Concerns;

use Filament\Actions\Action;
use Xentixar\FilamentContent\Filament\StandardActions;

trait HasIconFormActions
{
    protected function getSaveFormAction(): Action
    {
        return StandardActions::save(parent::getSaveFormAction());
    }

    protected function getCancelFormAction(): Action
    {
        return StandardActions::cancel(parent::getCancelFormAction());
    }

    protected function getCreateFormAction(): Action
    {
        return StandardActions::add(parent::getCreateFormAction());
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return StandardActions::createAnother(parent::getCreateAnotherFormAction());
    }
}
