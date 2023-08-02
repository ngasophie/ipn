<?php

namespace App\Support;

use Illuminate\Contracts\Hashing\Hasher;

class SHAHasher implements Hasher
{
    /**
     * Hash the given value.
     *
     * @param string $value
     *
     * @return false|string
     */
    public function make($value, array $options = [])
    {
        return hash('sha1', $value);
    }

    /**
     * Check the given plain value against a hash.
     *
     * @param string $value
     * @param string $hashedValue
     *
     * @return bool
     */
    public function check($value, $hashedValue, array $options = [])
    {
        return $this->make($value) === $hashedValue;
    }

    /**
     * Check if the given hash has been hashed using the given options.
     *
     * @param string $hashedValue
     *
     * @return bool
     */
    public function needsRehash($hashedValue, array $options = [])
    {
        return false;
    }

    public function info($hashedValue)
    {
        return $this->driver()->info($hashedValue);
    }
}
