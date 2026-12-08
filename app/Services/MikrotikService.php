<?php

namespace App\Services;

use RouterOS\Client;
use RouterOS\Query;
use Exception;

class MikrotikService
{
    protected ?Client $client = null;

    public function __construct()
    {
        try {
            $this->client = new Client([
                'host' => config('mikrotik.host'),
                'user' => config('mikrotik.user'),
                'pass' => config('mikrotik.pass'),
                'port' => config('mikrotik.port'),
                'timeout' => 5,
            ]);
        } catch (Exception $e) {
            $this->client = null;
        }
    }

    public function isConnected(): bool
    {
        return $this->client !== null;
    }

    /**
     * Ambil ringkasan resource & status hotspot untuk Dashboard
     */
    public function getDashboardStats(): array
    {
        if (!$this->isConnected()) {
            return ['connected' => false];
        }

        $users = $this->getUsers();
        $active = $this->getActiveUsers();

        $expiredCount = 0;
        $disabledCount = 0;

        foreach ($users as $u) {
            if (($u['disabled'] ?? 'false') === 'true') {
                $disabledCount++;
            }
            // Cek jika uptime sudah mencapai limit-uptime
            if (isset($u['limit-uptime']) && isset($u['uptime']) && $u['uptime'] >= $u['limit-uptime']) {
                $expiredCount++;
            }
        }

        return [
            'connected'      => true,
            'total_users'    => count($users),
            'active_users'   => count($active),
            'inactive_users' => max(0, count($users) - count($active)),
            'expired_users'  => $expiredCount,
            'disabled_users' => $disabledCount,
        ];
    }

    /**
     * Ambil daftar seluruh akun hotspot (/ip/hotspot/user/print)
     */
    public function getUsers(): array
    {
        if (!$this->isConnected()) return [];
        $query = new Query('/ip/hotspot/user/print');
        return $this->client->query($query)->read();
    }

    /**
     * Ambil daftar pengguna sedang aktif (/ip/hotspot/active/print)
     */
    public function getActiveUsers(): array
    {
        if (!$this->isConnected()) return [];
        $query = new Query('/ip/hotspot/active/print');
        return $this->client->query($query)->read();
    }

    /**
     * Tambah akun hotspot baru beserta limit durasi
     */
    public function createUser(array $data): array
    {
        $query = (new Query('/ip/hotspot/user/add'))
            ->equal('name', $data['username'])
            ->equal('password', $data['password'])
            ->equal('profile', $data['profile'] ?? 'default');

        if (!empty($data['limit_uptime'])) {
            $query->equal('limit-uptime', $data['limit_uptime']); // Contoh: 01:00:00 atau 30m
        }

        return $this->client->query($query)->read();
    }

    /**
     * Update user (password / durasi / status)
     */
    public function updateUser(string $id, array $data): array
    {
        $query = (new Query('/ip/hotspot/user/set'))
            ->equal('.id', $id)
            ->equal('name', $data['username']);

        if (!empty($data['password'])) {
            $query->equal('password', $data['password']);
        }
        if (isset($data['limit_uptime'])) {
            $query->equal('limit-uptime', $data['limit_uptime']);
        }

        return $this->client->query($query)->read();
    }

    /**
     * Enable atau Disable akun hotspot
     */
    public function toggleUserStatus(string $id, bool $disable): array
    {
        $endpoint = $disable ? '/ip/hotspot/user/disable' : '/ip/hotspot/user/enable';
        $query = (new Query($endpoint))->equal('.id', $id);
        return $this->client->query($query)->read();
    }

    /**
     * Hapus akun hotspot
     */
    public function deleteUser(string $id): array
    {
        $query = (new Query('/ip/hotspot/user/remove'))->equal('.id', $id);
        return $this->client->query($query)->read();
    }

    /**
     * Putus paksa sesi pengguna aktif (/ip/hotspot/active/remove)
     */
    public function kickActiveUser(string $activeId): array
    {
        $query = (new Query('/ip/hotspot/active/remove'))->equal('.id', $activeId);
        return $this->client->query($query)->read();
    }
}
