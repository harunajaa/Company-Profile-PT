<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use Illuminate\Contracts\Hashing\Hasher as HasherContract;
use Illuminate\Support\Str;

class AdminUserProvider extends EloquentUserProvider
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

        // First we will add each credential element to the query as a where clause.
        // Then we can execute the query to get the user.
        $query = $this->newModelQuery();

        foreach ($credentials as $key => $value) {
            if (Str::contains($key, 'password')) {
                continue;
            }

            // If the key is in the "wrapper" array we will split it into
            // multiple where clauses so we can add values to the query.
            if (isset($this->wrapperArray[$key])) {
                foreach ($this->wrapperArray[$key] as $w) {
                    $query->where($w, '=', $value);
                }
            } else {
                $query->where($key, '=', $value);
            }
        }

        // Add the condition for admin
        $query->where('is_admin', true);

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

        // Ensure the user is an admin
        if (! $user->is_admin) {
            return;
        }

        return $user;
    }
}