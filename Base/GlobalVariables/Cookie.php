<?php

namespace Source\Base\GlobalVariables;

use Source\Base\Core\GlobalVariable;
use Source\Base\Core\Interfaces\ValidatorInterface;

final class Cookie extends GlobalVariable
{
    /**
     * @var string
     */
    protected static string $global = '_COOKIE';

    /**
     * @param string $key
     * @param mixed $value
     * @param ValidatorInterface|null $validator
     */
    public static function set(string $key, $value, ValidatorInterface $validator = null)
    {
        parent::set($key, $value);

        setcookie($key, $value);
    }
}

