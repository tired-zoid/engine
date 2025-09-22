<?php

namespace Source\Project\Controllers;

use JetBrains\PhpStorm\NoReturn;
use Source\Base\Core\DataContainer;
use Source\Project\Responses\ApiResponse;
use Source\Project\Viewer\ApiViewer;

class IndexController
{
    /**
     * @param \Source\Base\Core\DataContainer $data_container
     * @param \Source\Project\Responses\ApiResponse $response
     * @return array
     */
    public function start(DataContainer $data_container, ApiResponse $response): array
    {
        return ApiViewer::getErrorBody(['value' => 'bad method']);
    }
}
