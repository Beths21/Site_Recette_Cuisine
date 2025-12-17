<?php

namespace App\Models;

class User
{
    private static function filePath(): string
    {
        // Use central STORAGE_PATH constant when available (migrated to app/config.php)
        if (defined('STORAGE_PATH')) return rtrim(STORAGE_PATH, '\/') . '/users.json';
        return __DIR__ . '/../Storage/users.json';
    }

    private static function ensureStorageExists(): void
    {
        $path = self::filePath();
        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        if (!file_exists($path)) {
            // create an empty JSON array with safe permissions
            file_put_contents($path, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
            @chmod($path, 0666);
        }
    }

    private static function readAll(): array
    {
        $path = self::filePath();
        self::ensureStorageExists();

        $handle = @fopen($path, 'r');
        if ($handle === false) return [];

        $contents = '';
        try {
            if (flock($handle, LOCK_SH)) {
                $contents = stream_get_contents($handle);
                flock($handle, LOCK_UN);
            } else {
                // fallback
                $contents = stream_get_contents($handle);
            }
        } finally {
            fclose($handle);
        }

        $data = json_decode($contents, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // If JSON is corrupt, return empty array and avoid overwriting without user consent
            return [];
        }

        return is_array($data) ? $data : [];
    }

    private static function writeAll(array $users): void
    {
        $path = self::filePath();
        self::ensureStorageExists();

        $tmp = $path . '.tmp';
        $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new \RuntimeException('Failed to encode users to JSON');
        }

        $written = @file_put_contents($tmp, $json, LOCK_EX);
        if ($written === false) {
            throw new \RuntimeException('Failed to write temporary storage file');
        }

        // atomic replace
        if (!@rename($tmp, $path)) {
            @unlink($tmp);
            throw new \RuntimeException('Failed to replace storage file atomically');
        }

        @chmod($path, 0666);
    }

    public static function findByEmail(string $email): ?array
    {
        $email = strtolower(trim($email));
        foreach (self::readAll() as $u) {
            if (strtolower($u['email']) === $email) return $u;
        }
        return null;
    }

    public static function create(string $name, string $email, string $password): array
    {
        $users = self::readAll();
        // 'favorites' => [],


        $emailNorm = strtolower(trim($email));
        foreach ($users as $u) {
            if (strtolower($u['email']) === $emailNorm) {
                throw new Exception("Cet email est déjà utilisé.");
            }
        }

        $newUser = [
            'id' => (int) (time() . rand(10, 99)),
            'name' => trim($name),
            'email' => $emailNorm,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('c'),
        ];

        $users[] = $newUser;
        self::writeAll($users);

        return $newUser;
    }

    public static function verifyLogin(string $email, string $password): ?array
    {
        $u = self::findByEmail($email);
        if (!$u) return null;

        return password_verify($password, $u['password_hash']) ? $u : null;
    }


    

    public static function addFavorite(int $userId, int $recetteId): void
    {
        $users = self::readAll();
        foreach ($users as &$u) {
            if ((int)$u['id'] === (int)$userId) {
                if (!isset($u['favorites']) || !is_array($u['favorites'])) $u['favorites'] = [];
                if (!in_array($recetteId, $u['favorites'], true)) {
                    $u['favorites'][] = $recetteId;
                }
                break;
            }
        }
        self::writeAll($users);
    }

    public static function removeFavorite(int $userId, int $recetteId): void
    {
        $users = self::readAll();
        foreach ($users as &$u) {
            if ((int)$u['id'] === (int)$userId) {
                if (!isset($u['favorites']) || !is_array($u['favorites'])) $u['favorites'] = [];
                $u['favorites'] = array_values(array_filter(
                    $u['favorites'],
                    fn($id) => (int)$id !== (int)$recetteId
                ));
                break;
            }
        }
        self::writeAll($users);
    }

    public static function getFavorites(int $userId): array
    {
        $u = null;
        foreach (self::readAll() as $user) {
            if ((int)$user['id'] === (int)$userId) { $u = $user; break; }
        }
        if (!$u) return [];
        if (!isset($u['favorites']) || !is_array($u['favorites'])) return [];
        return array_map('intval', $u['favorites']);
    }

}

// Backwards compatibility for non-namespaced code
if (!class_exists('User', false)) {
    class_alias(__NAMESPACE__ . '\\User', 'User');
}
?>
