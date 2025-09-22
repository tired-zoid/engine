<?php

namespace Source\Project\Models;

use Source\Base\Model\ModelPdo;

class Test extends ModelPdo
{
    /**
     * @var string|null
     */
    public static ?string $static_table = 'test_table';
}

