<?php

namespace App\Controllers;

use App\Models\TestimoniModel;
use CodeIgniter\RESTful\ResourceController;

class TestimoniController extends ResourceController
{
    protected $modelName = TestimoniModel::class;
    protected $format    = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        return $data ? $this->respond($data) : $this->failNotFound('Testimoni tidak ditemukan');
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data, 'Testimoni berhasil ditambahkan');
        }
        return $this->fail('Gagal menambahkan testimoni');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['status' => 'success', 'data' => $data]);
        }
        return $this->fail('Gagal memperbarui testimoni');
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id, 'message' => 'Testimoni dihapus']);
        }
        return $this->failNotFound('Testimoni tidak ditemukan');
    }
}
