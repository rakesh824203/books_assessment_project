<?php

namespace App\Controllers\Api;

use App\Controllers\BaseApiController;
use App\Models\BookModel;

class Books extends BaseApiController
{

    public function index()
    {
        $search = $this->request->getGet('search');
        $page = $this->request->getGet('page') ? (int)$this->request->getGet('page') : 1;
        $perPage = $this->request->getGet('per_page') ? (int)$this->request->getGet('per_page') : 10;

        $model = new BookModel();

        $result = $model->listBooks($search, $page, $perPage);

        $totalPages = ceil($result['total'] / $perPage);

        return $this->respond([
            'items' => $result['data'],
            'meta' => [
                'total' => $result['total'],
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => $totalPages,
                'search' => $search
            ]
        ]);
    }

    public function show($id)
    {
        $model = new BookModel();

        $book = $model->findActive((int)$id);

        if (!$book) {
            return $this->respond([
                'message' => 'Book not found'
            ]);
        }

        if (!empty($book['cover_image'])) {

            $book['cover_image_url'] = base_url($book['cover_image']);
        }

        return $this->respond($book);
    }

    public function create()
    {
        $data = $this->request->getPost();

        $rules = [
            'title'          => 'required|min_length[1]|max_length[200]',
            'author'         => 'required|min_length[1]|max_length[150]',
            'price'          => 'required|numeric|greater_than_equal_to[0]',
            'published_date' => 'permit_empty|valid_date[Y-m-d]',
            'cover_image'    => 'uploaded[cover_image]|max_size[cover_image,2048]|is_image[cover_image]'
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'errors' => $this->validator->getErrors()
            ], 422);
        }

        $image = $this->request->getFile('cover_image');

        $imageName = null;

        if ($image && $image->isValid() && !$image->hasMoved()) {

            $imageName = $image->getRandomName();

            $image->move(FCPATH . 'public/assets/image/', $imageName);
        }

        $bookData = [
            'title'          => trim($data['title']),
            'author'         => trim($data['author']),
            'price'          => $data['price'],
            'published_date' => $data['published_date'] ?? null,
            'cover_image'    => 'assets/image/' . $imageName
        ];

        $model = new BookModel();

        $id = $model->insert($bookData, true);

        return $this->respondCreated([
            'message' => 'Book created successfully',
            'data'    => $model->find($id)
        ]);
    }

    public function update($id)
    {
        // echo $id;die;
        $bookModel = new BookModel();

        $book = $bookModel->findActive((int)$id);

        if (!$book) {
            return $this->respond([
                'message' => 'Book not found'
            ]);
        }

        $data = $this->request->getPost();

        $rules = [
            'title'          => 'permit_empty|max_length[200]',
            'author'         => 'permit_empty|max_length[150]',
            'price'          => 'permit_empty|numeric',
            'published_date' => 'permit_empty|valid_date[Y-m-d]',
            'cover_image'    => 'permit_empty|max_size[cover_image,2048]|is_image[cover_image]'
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'errors' => $this->validator->getErrors()
            ]);
        }

        $image = $this->request->getFile('cover_image');

        if ($image && $image->isValid() && !$image->hasMoved()) {

            $imageName = $image->getRandomName();

            $image->move(ROOTPATH . 'public/assets/image/', $imageName);

            $data['cover_image'] = 'public/assets/image/' . $imageName;
        }

        $bookModel->update($id, $data);

        return $this->respond([
            'message' => 'Book updated successfully',
            'data'    => $bookModel->find($id)
        ]);
    }

    public function delete($id)
    {
        $model = new BookModel();

        $book = $model->findActive((int)$id);

        if (!$book) {
            return $this->respond([
                'message' => 'Book not found'
            ]);
        }

        $model->softDelete((int)$id);

        return $this->respond([
            'id' => (int)$id
        ]);
    }

    private function sanitize(array $data): array
    {
        $allowed = ['title', 'author', 'cover_image', 'price', 'published_date'];

        $out = [];

        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $out[$key] = is_string($data[$key])
                    ? trim($data[$key])
                    : $data[$key];
            }
        }

        return $out;
    }
}
