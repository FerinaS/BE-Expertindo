<?php

namespace App\Controllers;

use App\Models\StaffAhliModel;
use CodeIgniter\RESTful\ResourceController;

class StaffAhliController extends ResourceController
{
    protected $modelName = StaffAhliModel::class;
    protected $format    = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        return $data ? $this->respond($data) : $this->failNotFound('Staff ahli tidak ditemukan');
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data, 'Staff ahli berhasil ditambahkan');
        }
        return $this->fail('Gagal menambahkan staff ahli');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['status' => 'success', 'data' => $data]);
        }
        return $this->fail('Gagal memperbarui data staff ahli');
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id, 'message' => 'Staff ahli dihapus']);
        }
        return $this->failNotFound('Staff ahli tidak ditemukan');
    }
}
