<?php

namespace App\Http\Controllers;

use App\Http\Requests\Doc\DocumentRequest;
use App\Models\Category;
use App\Services\Documents\DocumentsService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentController extends Controller
{
    protected $service;

    public function __construct(DocumentsService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return Inertia::render('Documents/DocumentIndex', [
            'documents' => $this->service->getAll(),
            'categories' => Category::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Documents/DocumentCreate', [
            'categories' => Category::all(),
        ]);
    }

    public function store(DocumentRequest $request)
    {
        $this->service->store($request);

        return redirect()->route('documents.index')
            ->with('success', 'Document created successfully!');
    }

    public function show(string $id)
    {
        return Inertia::render('Documents/DocumentDetails', [
            'document' => $this->service->find($id),
        ]);
    }

    public function edit(string $id)
    {
        return Inertia::render('Documents/DocumentUpdate', [
            'document' => $this->service->find($id),
            'categories' => Category::all(),
        ]);
    }

    public function update(DocumentRequest $request, string $id)
    {
        $this->service->update($request, $id);

        return redirect()->route('documents.index')
            ->with('success', 'Document updated successfully!');
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);

        return redirect()->route('documents.index')
            ->with('success', 'Document deleted successfully!');
    }
}
