<?php

namespace Framework\Services\Results;

use Framework\Models\Sessions\Session;

/**
 * Represents the result of a login process.
 */
final readonly class LoginResult extends Result
{
    /**
     * @var ?Session The session that resulted from the login or null if the login failed.
     */
    public ?Session $session;

    /**
     * Initializes a new instance of the {@see LogoutResult} class.
     *
     * @param ResultCode $code The code that identifies the result.
     * @param ?Session $session The session that resulted from the login or null if the login failed.
     */
    private function __construct(ResultCode $code, ?Session $session = null)
    {
        parent::__construct($code);
        $this->session = $session;
    }

    /**
     * Creates a login result that indicates a success with the specified session.
     *
     * @param Session $session The session that resulted from the login.
     * @return LoginResult An object that represents the login success.
     */
    public static function success(Session $session): LoginResult
    {
        return new self(ResultCode::SUCCESS, $session);
    }

    /**
     * Creates a login result that indicates a failure occurred by a login of a not registered user.
     *
     * @return LoginResult An object that represents the login failure.
     */
    public static function userDoesNotExist(): LoginResult
    {
        return new self(ResultCode::USER_DOES_NOT_EXIST);
    }

    /**
     * Creates a login result that indicates a failure occurred by a login with not matching user credentials.
     *
     * @return LoginResult An object that represents the login failure.
     */
    public static function wrongCredentials(): LoginResult
    {
        return new self(ResultCode::WRONG_CREDENTIALS);
    }

    /**
     * Creates a login result that indicates a failure occurred by an internal error, e.g. a database error.
     *
     * @return LoginResult An object that represents the login failure.
     */
    public static function internalError(): LoginResult
    {
        return new self(ResultCode::INTERNAL_ERROR);
    }
}