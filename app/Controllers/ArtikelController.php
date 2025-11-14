<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use CodeIgniter\RESTful\ResourceController;

class ArtikelController extends ResourceController
{
    protected $modelName = ArtikelModel::class;
    protected $format    = 'json';

    // GET /api/artikel
    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond($data);
    }

    // GET /api/artikel/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Artikel dengan ID $id tidak ditemukan");
        }
        return $this->respond($data);
    }

    // POST /api/artikel
    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated([
                'status'  => 'success',
                'message' => 'Artikel berhasil dibuat',
                'data'    => $data
            ]);
        }
        return $this->fail('Gagal menambahkan artikel');
    }

    // PUT /api/artikel/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond([
                'status'  => 'success',
                'message' => 'Artikel berhasil diperbarui',
                'data'    => $data
            ]);
        }
        return $this->fail('Gagal memperbarui artikel');
    }

    // DELETE /api/artikel/{id}
    public function delete($id = null)
    {
        $artikel = $this->model->find($id);
        if (!$artikel) {
            return $this->failNotFound("Artikel dengan ID $id tidak ditemukan");
        }

        $this->model->delete($id);
        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "Artikel dengan ID $id berhasil dihapus"
        ]);
    }
}
