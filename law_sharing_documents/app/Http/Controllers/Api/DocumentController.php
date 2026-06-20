<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get all documents with their category
        $documents = Document::with('category')->get();

        // Get all categories
        $categories = Category::all();

        // Check if this is an Inertia request
        if ($request->header('X-Inertia')) {
            // Return Inertia response for Inertia requests
            return Inertia::render('Documents/DocumentIndex', [
                'documents' => $documents,
                'categories' => $categories,
            ]);
        }

        // Return JSON response for regular API requests
        return response()->json([
            'status' => 'success',
            'documents' => $documents,
            'categories' => $categories,
        ]);
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Get document content for viewing
     */
    public function getContent(string $id)
    {
        $document = Document::with('category')->findOrFail($id);
        
        $path = storage_path('app/public/' . $document->doc_upload);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        
        $content = '';
        try {
            if (file_exists($path)) {
                if ($ext === 'docx') {
                    $phpWord = \PhpOffice\PhpWord\IOFactory::load($path);
                    $sections = $phpWord->getSections();
                    foreach ($sections as $section) {
                        $elements = $section->getElements();
                        foreach ($elements as $element) {
                            if (method_exists($element, 'getText')) {
                                $content .= $element->getText() . ' ';
                            }
                        }
                    }
                } elseif ($ext === 'pdf') {
                    $parser = new \Smalot\PdfParser\Parser();
                    $pdf = $parser->parseFile($path);
                    $content = $pdf->getText();
                } elseif ($ext === 'xlsx') {
                    $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
                    foreach ($spreadsheet->getAllSheets() as $sheet) {
                        foreach ($sheet->getRowIterator() as $row) {
                            $cells = [];
                            foreach ($row->getCellIterator() as $cell) {
                                $cells[] = $cell->getValue();
                            }
                            $content .= implode(' ', $cells) . "\n";
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            $content = 'Could not extract file content: ' . $e->getMessage();
        }
        
        return response()->json([
            'document' => $document,
            'content' => $content
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
