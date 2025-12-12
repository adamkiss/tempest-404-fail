<?php

namespace App;

use Tempest\Http\Responses\NotFound;
use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\view;

final readonly class HomeController
{
    #[Get('/')]
    public function __invoke(): View|NotFound
    {
        return new NotFound('Testing 404');
        return view('./home.view.php');
    }
}
