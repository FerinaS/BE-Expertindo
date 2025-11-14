<?php

namespace App\Controllers;

use App\Models\InHouseTrainingModel;
use CodeIgniter\RESTful\ResourceController;

class InHouseTrainingController extends ResourceController
{
    protected $modelName = InHouseTrainingModel::class;
    protected $format    = 'json';

    // GET /api/in-house-training
    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond($data);
    }

    // GET /api/in-house-training/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Data training dengan ID $id tidak ditemukan");
        }
        return $this->respond($data);
    }

    // POST /api/in-house-training
    public function create()
    {
        $data = $this->request->getJSON(true);

        if ($this->model->insert($data)) {
            return $this->respondCreated([
                'status'  => 'success',
                'message' => 'Data training berhasil dibuat',
                'data'    => $data
            ]);
        }

        return $this->fail('Gagal menambahkan data training');
    }

    // PUT /api/in-house-training/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if ($this->model->update($id, $data)) {
            return $this->respond([
                'status'  => 'success',
                'message' => 'Data training berhasil diperbarui',
                'data'    => $data
            ]);
        }

        return $this->fail('Gagal memperbarui data training');
    }

    // DELETE /api/in-house-training/{id}
    public function delete($id = null)
    {
        $training = $this->model->find($id);
        if (!$training) {
            return $this->failNotFound("Data training dengan ID $id tidak ditemukan");
        }

        $this->model->delete($id);
        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "Data training dengan ID $id berhasil dihapus"
        ]);
    }
}
