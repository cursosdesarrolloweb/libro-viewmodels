<?php

use App\ViewModels\ViewModel;
use Illuminate\Http\Request;

test('los ViewModels siguen la convención', function () {
    expect('App\ViewModels')
        ->classes()
        ->toExtend(ViewModel::class)
        ->toHaveSuffix('ViewModel')
        ->ignoring([
            ViewModel::class,
            'App\ViewModels\Products\Concerns',
        ]);
});

test('los ViewModels no reciben la petición', function () {
    expect('App\ViewModels')->not->toUse([
        Request::class, 'request', 'App\Http\Requests',
    ]);
});
