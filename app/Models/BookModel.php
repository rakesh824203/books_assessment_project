<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';


    protected $useSoftDeletes = false;

    protected $allowedFields = ['title', 'author', 'cover_image', 'price', 'published_date', '_deleted',];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title'          => 'required|min_length[1]|max_length[200]',
        'author'         => 'required|min_length[1]|max_length[150]',
        'cover_image'    => 'permit_empty|max_length[255]',
        'price'          => 'required|numeric|greater_than_equal_to[0]',
        'published_date' => 'permit_empty|valid_date[Y-m-d]',
    ];

    public function active()
    {
        return $this->where('_deleted', 0);
    }


    public function listBooks(?string $search = null, int $page = 1, int $perPage = 10): array
    {
        $builder = $this->active();

        if (! empty($search)) {
            $builder->groupStart()
                ->like('title', $search)
                ->orLike('author', $search)
                ->groupEnd();
        }

        $total = $builder->countAllResults(false);

        if ($perPage > 0) {
            $offset = ($page - 1) * $perPage;
            $rows   = $builder->orderBy('id', 'DESC')->findAll($perPage, $offset);
        } else {
            $rows = $builder->orderBy('id', 'DESC')->findAll();
        }

        return [
            'data'  => $rows,
            'total' => $total,
        ];
    }

    public function softDelete(int $id): bool
    {
        return $this->update($id, ['_deleted' => 1]);
    }

    public function findActive(int $id)
    {
        return $this->where('id', $id)->where('_deleted', 0)->first();
    }
}
