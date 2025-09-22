<?php

namespace Source\Base\Core;

use Source\Base\Core\Exceptions\BadProjectNameException;
use Source\Base\Core\Exceptions\MethodNotFoundException;
use Source\Base\Core\Interfaces\CronInterface;
use Source\Base\Core\Interfaces\RulesInterface;

/**
 * Abstract Cron class.
 *
 * Provides base functionality for cron jobs.
 *
 * @package Source\Base\Core
 */
abstract class Cron implements CronInterface
{
    /**
     * Project name.
     *
     * @var string|null
     */
    protected $project = null;

    /**
     * Key for triggers folder.
     *
     * @var string
     */
    protected $triggers_folder_key = 'triggers:';

    /**
     * Cron constructor.
     *
     * @throws BadProjectNameException
     */
    public function __construct()
    {
        $this->setProjectName();
    }

    /**
     * Sets the project name based on the class name.
     *
     * @throws BadProjectNameException
     */
    protected function setProjectName(): void
    {
        $explode = explode('\\', static::class);
        $count = count($explode) - 1;

        $this->project = str_replace('Cron', '', $explode[$count]);

        preg_match_all('#[A-Z]{1,5}[a-z]*#', $this->project, $project);

        if ($project[0][0] ?? false) {
            $this->project = strtolower(implode('_', $project[0]));
        } else {
            throw new BadProjectNameException('Bad project name');
        }
    }

    /**
     * Executes a function while a trigger condition is met.
     *
     * @param string $function
     * @param mixed $connector
     * @param RulesInterface $rules
     * @param mixed ...$values
     * @throws MethodNotFoundException
     */
    public function whileTrigger(string $function, $connector, RulesInterface $rules, ...$values): void
    {
        if (is_callable([static::class, $function])) {
            $trigger = $rules->function;

            while ($connector->exists($this->triggers_folder_key . $this->project . ":" . $trigger)) {
                $this->$function($rules, ...$values);
                usleep(2000);
            }
        } else {
            throw new MethodNotFoundException('No ' . static::class . ' method ' . $function);
        }
    }

    /**
     * Retrieves the trigger name based on the function name.
     *
     * @param string $function
     * @return string
     */
    public function getTriggerName(string $function): string
    {
        return preg_replace(
            '#([A-Z][a-z]+)#su',
            '_$1',
            str_replace($this->project ?? null, '', $function)
        );
    }
}