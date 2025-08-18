<?php
declare(strict_types=1);

namespace App\Core;

use Exception;

class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function bind(string $id, callable $factory): void
    {
        $this->bindings[$id] = $factory;
    }

    /**
     * @throws Exception
     */
    public function get(string $id)
    {
        if (!isset($this->bindings[$id])) {
            throw new Exception("Aucune recette trouvée pour '$id' dans le conteneur.");
        }

        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        $factory = $this->bindings[$id];
        $instance = $factory($this);

        $this->instances[$id] = $instance;

        return $instance;
    }
}
