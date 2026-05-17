<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['username','password','full_name','email','role','status','last_login','employee_id','customer_id','profile_photo'];
    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function findByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    public function touchLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }
}
