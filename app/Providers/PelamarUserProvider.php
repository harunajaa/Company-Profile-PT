<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use Illuminate\Contracts\Hashing\Hasher as HasherContract;
use Illuminate\Support\Str;

class PelamarUserProvider extends EloquentUserProvider
{
    /**
     * Retrieve a user by the given credentials.
     *
     * @param  array  $credentials
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials) ||
            (count($credentials) === 1 &&
             empty($this->arrayGet($credentials, $this->usernameColumn)))) {
            return;
        }

        $query = $this->newModelQuery();

        foreach ($credentials as $key => $value) {
            if (Str::contains($key, 'password')) {
                continue;
            }

            if (isset($this->wrapperArray[$key])) {
                foreach ($this->wrapperArray[$key] as $w) {
                    $query->where($w, '=', $value);
                }
            } else {
                $query->where($key, '=', $value);
            }
        }

        $query->where('is_admin', false);

        return $query->first();
    }

    /**
     * Retrieve a user by their identifier.
     *
     * @param  mixed  $identifier
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function retrieveById($identifier)
    {
        $user = $this->newModelQuery()->find($identifier, ['*']);

        if (! $user) {
            return;
        }

        if ($user->is_admin) {
            return;
        }

        return $user;
    }
}
