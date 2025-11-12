<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use CodeIgniter\RESTful\ResourceController;

class Artikel extends ResourceController
{
    protected $modelName = ArtikelModel::class;
    protected $format    = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        return $data ? $this->respond($data) : $this->failNotFound('Artikel tidak ditemukan');
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data, 'Artikel berhasil dibuat');
        }
        return $this->fail('Gagal menambahkan artikel');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['status' => 'success', 'data' => $data]);
        }
        return $this->fail('Gagal memperbarui artikel');
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id, 'message' => 'Artikel dihapus']);
        }
        return $this->failNotFound('Artikel tidak ditemukan');
    }
}
