<?php

namespace PHPNomad\Di\Interfaces;

/**
 * Resets every object that has been built and implements CanReset.
 *
 * The container implements this, because it already holds every object it has
 * built. A platform integration that serves many requests per process calls
 * reset() between requests. Objects that were never built are not built just
 * to be reset.
 */
interface Resetter
{
    /**
     * Calls reset() on every built object that implements CanReset.
     */
    public function reset(): void;
}
