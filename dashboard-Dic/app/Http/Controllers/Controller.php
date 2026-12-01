<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

abstract class Controller
{
    /**
     * Cache::remember() alone lets every concurrent request that misses the cache run the
     * expensive callback at once (a "stampede") — exactly what happens when many dashboard
     * users load the same period right as the cache expires. This wraps it with a lock so
     * only one request computes the value while the rest wait for it (or reuse it once ready).
     * If the lock can't be acquired in time, we fall back to computing uncached rather than
     * failing the request.
     */
    protected function rememberLocked(string $key, int $ttlSeconds, \Closure $callback)
    {
        $value = Cache::get($key);
        if ($value !== null) {
            return $value;
        }

        try {
            return Cache::lock($key . ':lock', 15)->block(10, function () use ($key, $ttlSeconds, $callback) {
                $value = Cache::get($key);
                if ($value !== null) {
                    return $value;
                }

                $value = $callback();
                Cache::put($key, $value, $ttlSeconds);

                return $value;
            });
        } catch (LockTimeoutException $e) {
            return $callback();
        }
    }
}
