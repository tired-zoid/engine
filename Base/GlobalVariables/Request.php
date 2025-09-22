<?php

namespace Source\Base\GlobalVariables;

use Source\Base\Core\GlobalVariable;

final class Request extends GlobalVariable
{
    /**
     * @var string
     */
    protected static string $global = '_REQUEST';
}

