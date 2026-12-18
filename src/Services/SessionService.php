<?php

namespace Framework\Services;

use Framework\Authentication\PasswordHelper;
use Framework\Authentication\SessionHelper;
use Framework\Models\Sessions\Session;
use Framework\Models\Users\User;
use Framework\Models\Users\UserWithCredentials;
use Framework\Repositories\SessionRepository;
use Framework\Repositories\UserRepository;
use Framework\Services\Results\LoginResult;
use Framework\Services\Results\LogoutResult;
use Framework\Services\Results\SignupResult;

/**
 * Represents a service that handles business processes for logins, logouts, and signups.
 */
readonly abstract class SessionService
{
    /**
     * Initializes a new instance of the {@see SessionService} class.
     *
     * @param SessionRepository $sessionRepository The repository responsible for retrieving and storing sessions.
     * @param UserRepository $userRepository The repository responsible for retrieving and storing users.
     */
    public function __construct(
        protected SessionRepository $sessionRepository,
        protected UserRepository $userRepository
    )
    {
    }

    /**
     * Logs the specified user in by their credentials.
     *
     * @param string $username The name of the user to log in.
     * @param string $password The password of th user to log in.
     * @return LoginResult An object representing the result of the login process.
     */
    public abstract function login(string $username, string $password): LoginResult;

    /**
     * Logs a user out by their specified session.
     *
     * @param Session $session The session owned by the user.
     * @return LogoutResult An object representing the result of the logout process.
     */
    public abstract function logout(Session $session): LogoutResult;

    /**
     * Signs the specified user up by their credentials.
     *
     * @param string $username The name of the user to sign up.
     * @param string $password The password of th user to sign up.
     * @return SignupResult An object representing the result of the signup process.
     */
    public abstract function signup(string $username, string $password): SignupResult;

    /**
     * Determines whether the specified password matches the user's credentials.
     *
     * @param UserWithCredentials $user The user.
     * @param string $password The password to check.
     * @return bool True if the specified password matches the user's credentials, otherwise, false.
     */
    protected function checkCredentials(UserWithCredentials $user, string $password): bool
    {
        $hash = $user->hash ?? throw new \RuntimeException("Hash must be set.");
        return PasswordHelper::verifyPassword($password, $hash);
    }

    /**
     * Creates a new session for the specified user.
     *
     * @param User $user The user to create the session for.
     * @return ?Session An object representing the created session or null if an internal error occurred.
     */
    protected function createSessionFor(User $user): ?Session
    {
        $plainSession = SessionHelper::create($user);
        $session = new Session($plainSession->tokenHash, $plainSession->expiresAt, $plainSession->createdAt, $plainSession->owner);

        if (!$this->sessionRepository->save($session))
            return null;

        SessionHelper::setSessionCookie($plainSession);
        return $session;
    }
}