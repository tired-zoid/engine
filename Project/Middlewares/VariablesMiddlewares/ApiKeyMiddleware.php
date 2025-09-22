<?php

namespace Source\Project\Middlewares\VariablesMiddlewares;

use Source\Base\Core\Middleware;
use Source\Base\LogicManagers\MiddlewareManager;
use Source\Project\Connectors\PdoConnector;
use Source\Project\DataContainers\InformationDC;
use Source\Project\DataContainers\VariablesDC;
use Source\Project\Models\Users;

final class ApiKeyMiddleware extends Middleware
{
    /**
     * @param callable $next
     * @return bool
     * @throws \Exception
     */
    public function handle(callable $next): bool
    {
        $query_builder = Test::newQueryBuilder()
            ->select([
                '*'
            ])
            ->where([
                'BINARY token = ' . '"' . VariablesDC::get('token') . '"'
            ])
            ->groupBy('users.id')
            ->limit(1);


        InformationDC::set('user', PdoConnector::execute($query_builder)[0] ?? null);
        MiddlewareManager::errorSet('token');

        return false;

    }
}