<?php
namespace Source\Base\Core;

use Source\Base\Core\Interfaces\ValidatorInterface;

/**
 * Class GlobalVariable
 * Provides a structure for managing global variables within the application.
 *
 */
abstract class GlobalVariable
{
    /**
     * @var array
     */
    public static array $data = [];

    /**
     * GlobalVariable constructor.
     * Making the constructor private to follow the singleton pattern.
     */
    private function __construct() { }

    /**
     * Clone magic method.
     * Making clone magic method private to prevent cloning of the singleton instance.
     */
    private function __clone() { }

    /**
     * Wakeup magic method.
     * Throwing an exception to prevent unserialization of the singleton instance.
     *
     * @throws \Exception
     */
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize a singleton.");
    }

    /**
     * Check if a key belongs to the global variables.
     *
     * @param string $key
     * @return boolean
     */
    public static function belong(string $key): bool
    {
        return isset($GLOBALS['_' . static::getClass()][$key]);
    }

    /**
     * Set a global variable.
     *
     * @param string $key
     * @param mixed $value
     * @param Validator|null $validator
     */
    public static function set(string $key, $value, ValidatorInterface $validator = null)
    {
        if ($validator && !$validator->validate($value)) {
            // Handle validation error
            return;
        }

        $GLOBALS['_' . static::getClass()][$key] = $value;
        static::$data[$key] = $value;
    }

    /**
     * Set multiple global variables.
     *
     * @param array $array
     * @param Validator|null $validator
     */
    public static function mSet(array $array, ValidatorInterface $validator = null)
    {
        foreach ($array as $key => $value) {
            static::set($key, $value, $validator);
        };
    }

    /**
     * Set a global variable if it does not exist.
     *
     * @param string $key
     * @param mixed $value
     * @param Validator|null $validator
     */
    public static function setNx(string $key, $value, ValidatorInterface $validator = null)
    {
        if (!static::get($key)) {
            static::set($key, $value, $validator);
        }
    }

    /**
     * Get a global variable.
     *
     * @param string $key
     * @return mixed
     */
    public static function get(string $key)
    {
        return $GLOBALS['_' . static::getClass()][$key] ?? null;
    }

    /**
     * Get multiple global variables.
     *
     * @param array|null $keys
     * @return array
     */
    public static function mGet(array $keys = null): array
    {
        $result = [];

        if (!$keys) {
            $keys = array_keys($GLOBALS['_' . static::getClass()]);
        }

        foreach ($keys as $key) {
            $result[$key] = static::get($key);
        }

        return $result;
    }

    /**
     * Get the class name.
     *
     * @return string
     */
    public static function getClass(): string
    {
        $explode_array = explode('\\', static::class );

        return strtoupper(end($explode_array));
    }
}
