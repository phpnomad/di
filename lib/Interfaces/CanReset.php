<?php

namespace PHPNomad\Di\Interfaces;

/**
 * An object that keeps per-request state in its properties and can return to
 * a fresh state.
 *
 * Long-running runtimes, such as FrankenPHP worker mode, serve many requests
 * from one process. The container keeps every object it builds for the life
 * of that process, so any object that remembers something about the current
 * request must clear it before the next one starts. Implement this interface
 * on such objects. A Resetter calls reset() between requests.
 *
 * Runtimes that start each request in a fresh process, such as php-fpm,
 * classic-mode FrankenPHP, and WordPress, never call reset().
 */
interface CanReset
{
    /**
     * Clears any state that belongs to a single request.
     *
     * Implementations must leave the object usable for the next request, and
     * must keep anything that is safe to share across requests, such as
     * configuration and injected dependencies.
     */
    public function reset(): void;
}
