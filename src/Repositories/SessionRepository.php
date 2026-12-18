<?php

namespace Framework\Repositories;

use Framework\Models\Sessions\Session;
use Framework\Models\Sessions\SessionTokenHashProvider;

/**
 * Represents a repository that handles finding, saving, and deleting operation for session data.
 */
readonly abstract class SessionRepository extends Repository
{
    /**
     * Retrieves a session by its token hash.
     *
     * @param string|SessionTokenHashProvider $tokenHash The token hash to look for.
     * @return ?Session An object representing the retrieves session or null if no session with the specified token hash was be found.
     */
    public abstract function findByTokenHash(string|SessionTokenHashProvider $tokenHash): ?Session;

    /**
     * Stores the session data.
     *
     * @param Session $session The session to store.
     * @return bool True if the session could be stored; otherwise, false.
     */
    public abstract function save(Session $session): bool;

    /**
     * Deletes a session.
     *
     * @param string|SessionTokenHashProvider $tokenHash The session token hash that identifies the session to delete.
     * @return bool True if the session could be deleted; otherwise, false.
     */
    public abstract function delete(string|SessionTokenHashProvider $tokenHash): bool;
}