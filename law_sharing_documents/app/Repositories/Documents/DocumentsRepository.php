<?php

namespace App\Repositories\Documents;

use App\Interfaces\Documents\DocumentsInterface;
use App\Models\Document;

class DocumentsRepository implements DocumentsInterface
{
    public function getAll()
    {
        return Document::with('category')->get();
    }

    public function store($data)
    {
        return Document::create($data);
    }

    public function find($id)
    {
        return Document::with('category')->findOrFail($id);
    }

    public function update($id, $data)
    {
        $document = Document::findOrFail($id);
        $document->update($data);
        return $document;
    }

    public function delete($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();
        return $document;
    }
}