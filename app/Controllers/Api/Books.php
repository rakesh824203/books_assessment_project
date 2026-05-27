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

        $book = $model->findActive($id);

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
        $model = new BookModel();

        $data = $this->request->getJSON(true);

        if (empty($data)) {
            return $this->respond([
                'message' => 'No data provided'
            ]);
        }

        $rules = [
            'title'          => 'required|max_length[200]',
            'author'         => 'required|max_length[150]',
            'price'          => 'required|numeric',
            'published_date' => 'permit_empty|valid_date[Y-m-d]',
            'cover_image'    => 'required'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->respond([
                'message' => 'Validation failed',
                'errors'  => $this->validator->getErrors()
            ]);
        }

        if (!empty($data['cover_image'])) {

            $image = $data['cover_image'];

            $image = str_replace(' ', '+', $image);

            if (strpos($image, ',') !== false) {
                $image = explode(',', $image)[1];
            }

            $imageBinary = base64_decode($image);

            if ($imageBinary === false) {
                return $this->respond([
                    'message' => 'Invalid base64 image'
                ]);
            }

            $fileName = uniqid() . '.png';

            $path = FCPATH . 'public/assets/image/' . $fileName;

            file_put_contents($path, $imageBinary);

            $data['cover_image'] = 'public/assets/image/' . $fileName;
        }

        $id = $model->insert($data);

        return $this->respond([
            'message' => 'Book created successfully',
            'id'      => $id
        ]);
    }

    public function update($id)
    {
        $bookModel = new BookModel();

        $book = $bookModel->find($id);

        if (!$book) {
            return $this->respond([
                'message' => 'Book not found'
            ]);
        }

        $data = $this->request->getJSON(true);

        if (empty($data)) {
            return $this->respond([
                'message' => 'No data received'
            ]);
        }

        if (!empty($data['cover_image'])) {

            $image = $data['cover_image'];

            $image = str_replace(' ', '+', $image);

            if (strpos($image, ',') !== false) {
                $image = explode(',', $image)[1];
            }

            $imageBinary = base64_decode($image);

            $imageName = uniqid() . '.png';

            file_put_contents(
                ROOTPATH . 'public/assets/image/' . $imageName,
                $imageBinary
            );

            $data['cover_image'] = 'public/assets/image/' . $imageName;
        } else {

            $data['cover_image'] = $book['cover_image'];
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
}
