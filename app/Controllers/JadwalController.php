<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use CodeIgniter\RESTful\ResourceController;

class JadwalController extends ResourceController
{
    protected $modelName = JadwalModel::class;
    protected $format    = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        return $data ? $this->respond($data) : $this->failNotFound('Jadwal tidak ditemukan');
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data, 'Jadwal berhasil dibuat');
        }
        return $this->fail('Gagal menambahkan jadwal');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['status' => 'success', 'data' => $data]);
        }
        return $this->fail('Gagal memperbarui jadwal');
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id, 'message' => 'Jadwal dihapus']);
        }
        return $this->failNotFound('Jadwal tidak ditemukan');
    }
}
