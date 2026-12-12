<?php
/*
 * Vacation Spots - Shared Functions
 * Stores PHP sessions in the MySQL vacation_sessions table.
 */

require_once __DIR__ . '/config_db.php';

/*
 * Custom MySQL session handler.
 */
class VacationSessionHandler implements SessionHandlerInterface {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function open(string $path, string $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read(string $id): string|false {
        try {
            $stmt = $this->pdo->prepare(
                'SELECT session_data
                 FROM vacation_sessions
                 WHERE session_id = ?'
            );

            $stmt->execute([$id]);
            $data = $stmt->fetchColumn();

            return $data === false ? '' : $data;

        } catch (Throwable $exception) {
            error_log(
                'VACATION SESSION READ ERROR: ' .
                $exception->getMessage()
            );

            return false;
        }
    }

    /*
     * Save session data to MySQL.
     */
    public function write(string $id, string $data): bool {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO vacation_sessions
                    (session_id, session_data, last_activity)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    session_data = VALUES(session_data),
                    last_activity = VALUES(last_activity)'
            );

            $result = $stmt->execute([
                $id,
                $data,
                time()
            ]);

            error_log(
                'VACATION SESSION WRITE: ID fingerprint: ' .
                substr(hash('sha256', $id), 0, 12) .
                ' | Data length: ' . strlen($data) .
                ' | Contains user ID: ' .
                (strpos($data, 'vacations_user_id') !== false
                    ? 'YES'
                    : 'NO') .
                ' | Result: ' .
                ($result ? 'SUCCESS' : 'FAILED')
            );

            return $result;

        } catch (Throwable $exception) {

            error_log(
                'VACATION SESSION WRITE ERROR: ' .
                $exception->getMessage()
            );

            return false;
        }
    }

    /*
     * Delete a session.
     */
    public function destroy(string $id): bool {
        try {
            $stmt = $this->pdo->prepare(
                'DELETE FROM vacation_sessions
                 WHERE session_id = ?'
            );

            return $stmt->execute([$id]);

        } catch (Throwable $exception) {
            error_log(
                'VACATION SESSION DESTROY ERROR: ' .
                $exception->getMessage()
            );

            return false;
        }
    }

    /*
     * Remove expired sessions.
     */
    public function gc(int $max_lifetime): int|false {
        try {
            $stmt = $this->pdo->prepare(
                'DELETE FROM vacation_sessions
                 WHERE last_activity < ?'
            );

            $stmt->execute([
                time() - $max_lifetime
            ]);

            return $stmt->rowCount();

        } catch (Throwable $exception) {
            error_log(
                'VACATION SESSION GC ERROR: ' .
                $exception->getMessage()
            );

            return false;
        }
    }
}

/*
 * Configure the application session.
 */
if (session_status() === PHP_SESSION_NONE) {

    session_name('VACATIONSESSID');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/web250/vacations/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    $handler = new VacationSessionHandler($pdo);

    session_set_save_handler($handler, true);

    if (!session_start()) {
        error_log(
            'VACATION ERROR: Could not start MySQL session.'
        );

        http_response_code(500);
        exit('Unable to start your session.');
    }
}

/*
 * Safely display text.
 */
function h($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

/*
 * Generate or retrieve the CSRF token.
 */
function csrfToken(): string {
    if (
        !isset($_SESSION['vacations_csrf']) ||
        !is_string($_SESSION['vacations_csrf']) ||
        $_SESSION['vacations_csrf'] === ''
    ) {
        $_SESSION['vacations_csrf'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['vacations_csrf'];
}

/*
 * Verify submitted forms.
 */
function verifyCsrf(): void {
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['vacations_csrf'] ?? '';

    $tokensMatch =
        is_string($submittedToken) &&
        is_string($sessionToken) &&
        $submittedToken !== '' &&
        $sessionToken !== '' &&
        hash_equals($sessionToken, $submittedToken);

    if (!$tokensMatch) {
        http_response_code(403);

        exit(
            'Your session expired. Refresh the page and try again.'
        );
    }
}

/*
 * Check login status.
 */
function isLoggedIn(): bool {
    return isset($_SESSION['vacations_user_id'])
        && (int)$_SESSION['vacations_user_id'] > 0;
}

/*
 * Require authentication.
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/*
 * Return current user ID.
 */
function currentUserId(): int {
    return (int)($_SESSION['vacations_user_id'] ?? 0);
}

/*
 * Store temporary messages.
 */
function setFlash(string $message): void {
    $_SESSION['vacations_flash'] = $message;
}

/*
 * Retrieve temporary messages.
 */
function getFlash(): string {
    $message = $_SESSION['vacations_flash'] ?? '';

    unset($_SESSION['vacations_flash']);

    return $message;
}

/*
 * Validate optional dates.
 */
function validDateOrBlank(string $date): bool {
    if ($date === '') {
        return true;
    }

    $parsed = DateTime::createFromFormat(
        'Y-m-d',
        $date
    );

    return $parsed &&
        $parsed->format('Y-m-d') === $date;
}
