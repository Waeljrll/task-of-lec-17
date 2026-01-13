<?php

class Session
{
    /**
     * Start session if not started
     */
    private static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Alias to has() for readability.
     */
    public static function check(string $key): bool
    {
        return self::has($key);
    }

    /**
     * Set value in session
     */
    public static function set(string $key, $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get value from session
     */
    public static function get(string $key)
    {
        self::start();
        return self::has($key) ? $_SESSION[$key] : null;
    }

    /**
     * Check if key exists in session
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Flash message (get once then delete)
     */
    public static function flash(string $key)
    {
        self::start();

        if (self::has($key)) {
            $value = $_SESSION[$key];
            unset($_SESSION[$key]);
            return $value;
        }

        return null;
    }

    /**
     * Remove specific key from session
     */
    public static function remove(string $key): void
    {
        self::start();

        if (self::has($key)) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Get all session data
     */
    public static function getAll(): array
    {
        self::start();
        return $_SESSION;
    }

    /**
     * Destroy all session data
     */
    public static function removeAll(): void
    {
        self::start();
        session_unset();          // clear current session variables
        $_SESSION = [];           // ensure superglobal is emptied for this request
        session_destroy();        // end the session
    }
}
