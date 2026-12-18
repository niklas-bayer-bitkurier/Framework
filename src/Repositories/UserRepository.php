<?php

namespace Framework\Repositories;

use PDO;
use PDOStatement;
use Framework\Models\Users\User;
use Framework\Models\Users\UserCreateData;
use Framework\Models\Users\UserIdProvider;
use Framework\Models\Users\UserNameProvider;
use Framework\Models\Users\UserUpdateData;
use Framework\Models\Users\UserWithCredentials;

/**
 * Represents a repository class for a {@see User}.
 */
readonly abstract class UserRepository extends Repository
{
    /**
     * Retrieves all users.
     *
     * @return array<User> An array containing all user objects.
     */
    public abstract function findAll(): array;

    /**
     * Retrieves a user by their ID.
     *
     * @param int|UserIdProvider $id The ID of the user to retrieve.
     * @return ?User An object representing the retrieved user or null if no user with the specified ID was found.
     */
    public abstract function findById(int|UserIdProvider $id): ?User;

    /**
     * Retrieves a user by their name.
     *
     * @param string|UserNameProvider $username The name of the user to retrieve.
     * @return ?User An object representing the retrieved user or null if no user with the specified name was found.
     */
    public abstract function findByUsername(string|UserNameProvider $username): ?User;

    /**
     * Retrieves a user and their credentials by their name.
     *
     * @param string|UserNameProvider $username The name of the user to retrieve.
     * @return ?UserWithCredentials An object representing the retrieved user or null if no user with the specified name was found.
     */
    public abstract function findByUsernameIncludingHash(string|UserNameProvider $username): ?UserWithCredentials;

    /**
     * Stores the user data.
     *
     * @param UserCreateData $user The user to store.
     * @return ?User An object representing the stored user.
     */
    public abstract function save(UserCreateData $user): ?User;

    /**
     * Updates a user.
     *
     * @param UserUpdateData $user The user to update.
     * @return bool True if the user could be updated; otherwise, false.
     */
    public abstract function update(UserUpdateData $user): bool;

    /**
     * Deletes a user.
     *
     * @param int|UserIdProvider $id The ID of the user to delete.
     * @return bool True if the user could be deleted; otherwise, false.
     */
    public abstract function delete(int|UserIdProvider $id): bool;

    /**
     * Checks whether the specified user exists.
     *
     * The user is identified by either their ID or username.
     * If a user ID is provided, only the ID is checked.
     * In this case, the username is ignored,
     * even if it differs from the stored one.
     *
     * @param UserIdProvider|UserNameProvider $user The user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public function exists(UserIdProvider|UserNameProvider $user): bool
    {
        if ($user->id > 0)
            return $this->existsById($user->id);
        return $this->existsByUsername($user->name);
    }

    /**
     * Checks whether a user with the specified ID exists.
     *
     * @param int|UserIdProvider $id The ID of the user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public abstract function existsById(int|UserIdProvider $id): bool;

    /**
     * Checks whether a user with the specified name exists.
     *
     * @param string|UserNameProvider $username The name of the user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public abstract function existsByUsername(string|UserNameProvider $username): bool;

    /**
     * Fetches the specified statement and maps the results to an user array.
     *
     * @param PDOStatement $stmt The statement to fetch from.
     * @return array<User> An array containing all fetched user objects.
     */
    protected static function fetchUsers(PDOStatement $stmt): array
    {
        return array_map(
            fn (array $args) => new User(...$args),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    /**
     * Fetches the specified statement once.
     *
     * @template T of User
     * @param PDOStatement $stmt The statement to fetch.
     * @param ?callable(mixed ...$args): T $handler A callable that calls the constructor with specified arguments if children of {@see User} are preferred. Null if you want a normal user object.
     * @return ?T An object representing the fetched user.
     */
    protected static function fetchUser(PDOStatement $stmt, ?callable $handler = null): ?User {
        $handler ??= fn (...$args): User => new User(...$args);
        $args = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$args) {
            return null;
        }

        return $handler(...$args);
    }
}