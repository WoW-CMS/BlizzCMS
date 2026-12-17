<?php
namespace App\Models;
use CodeIgniter\Model;
class RealmModel extends Model
{
    protected $table = 'realms';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $allowedFields = [];
    protected $useTimestamps = false;
    public function allForHomepage(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }
    public function isReachable(object $realm, float $timeout = 1.0): bool
    {
        if (empty($realm->realm_hostname) || empty($realm->realm_port)) return false;
        $port = (int) $realm->realm_port;
        if ($port < 1 || $port > 65535) return false;
        $socket = @fsockopen((string) $realm->realm_hostname, $port, $errorCode, $errorMessage, max(0.1, $timeout));
        if (! is_resource($socket)) return false;
        fclose($socket);
        return true;
    }
}
