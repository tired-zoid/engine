<?php

namespace Source\Project\Controllers\Base;

use Source\Base\Core\Controller;

abstract class BaseController extends Controller
{
    #[\Override] public static function isController(string $name = null): bool
    {
        // TODO: Implement isController() method.
    }

    #[\Override] public function default(): array
    {
        return ['value' => 'error'];
    }
}
