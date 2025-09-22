<?php

namespace Source\Project\Models;

use Source\Base\Model\ModelPdo;

/**
 * @property int|null $is_banned
 * @property mixed|string[] $markets
 */
class Users extends ModelPdo
{
    /**
     * @var int
     */
    public int $id;
    /**
     * @var string
     */
    public string $token;
    /**
     * @var int
     */
    public int $balance;
    /**
     * @var int
     */
    public int $created_at;
    /**
     * @var string|null
     */
    public static ?string $static_table = 'users';

}

