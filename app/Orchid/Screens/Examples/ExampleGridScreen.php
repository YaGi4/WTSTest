<?php

namespace App\Orchid\Screens\Examples;

use Orchid\Screen\Action;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;

class ExampleGridScreen extends Screen
{
    
    public function query(): iterable
    {
        return [];
    }

    
    public function name(): ?string
    {
        return 'Grid System';
    }

    
    public function description(): ?string
    {
        return 'Use powerful grid to build layouts';
    }

    
    public function commandBar(): iterable
    {
        return [];
    }

    
    public function layout(): iterable
    {
        $template = Layout::view('platform::dummy.block');

        return [
            Layout::split([
                $template,
                $template,
            ])->ratio('30/70')->reverseOnPhone(),

            Layout::split([
                $template,
                $template,
            ])->ratio('40/60'),

            Layout::split([
                $template,
                $template,
            ])->ratio('50/50'),

            Layout::split([
                $template,
                $template,
            ])->ratio('60/40'),

            Layout::split([
                $template,
                $template,
            ])->ratio('70/30'),
        ];
    }
}
