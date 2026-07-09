<?php

namespace Xentixar\FilamentContent\Filament;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;

class StandardActions
{
    public static function create(CreateAction $action): CreateAction
    {
        return $action->icon('heroicon-o-plus');
    }

    public static function edit(EditAction $action): EditAction
    {
        return $action->icon('heroicon-o-pencil-square');
    }

    public static function delete(DeleteAction $action): DeleteAction
    {
        return $action->icon('heroicon-o-trash');
    }

    public static function forceDelete(ForceDeleteAction $action): ForceDeleteAction
    {
        return $action->icon('heroicon-o-trash');
    }

    public static function restore(RestoreAction $action): RestoreAction
    {
        return $action->icon('heroicon-o-arrow-uturn-left');
    }

    public static function deleteBulk(DeleteBulkAction $action): DeleteBulkAction
    {
        return $action->icon('heroicon-o-trash');
    }

    public static function forceDeleteBulk(ForceDeleteBulkAction $action): ForceDeleteBulkAction
    {
        return $action->icon('heroicon-o-trash');
    }

    public static function restoreBulk(RestoreBulkAction $action): RestoreBulkAction
    {
        return $action->icon('heroicon-o-arrow-uturn-left');
    }

    public static function save(Action $action): Action
    {
        return $action->icon('heroicon-o-check');
    }

    public static function cancel(Action $action): Action
    {
        return $action->icon('heroicon-o-x-mark');
    }

    public static function createAnother(Action $action): Action
    {
        return $action->icon('heroicon-o-plus-circle');
    }

    public static function add(Action $action): Action
    {
        return $action->icon('heroicon-o-plus');
    }

    public static function remove(Action $action): Action
    {
        return $action->icon('heroicon-o-trash');
    }
}
