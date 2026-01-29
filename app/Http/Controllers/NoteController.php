<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Http\JsonResponse;

class NoteController extends Controller
{
    public function index(): JsonResponse
    {
        $notes = Note::all();
        return response()->json($notes);
    }


    public function store(NoteRequest $request): JsonResponse
    {
        $note = Note::create($request->all());
        return response()->json([
            'success' => true,
            'data' => $note
            ], 201);
    }


    public function show(Note $note): JsonResponse
    {
        return response()->json($note);
    }


    public function update(NoteRequest $request, Note $note): JsonResponse
    {
        $note->update($request->all());
        return response()->json([
            'success' => true,
            'data' => $note
            ], 200);
    }


    public function destroy(Note $note): JsonResponse
    {
        $note->delete();
        return response()->json([
            'message' => 'Note deleted successfully'
            ], 200);
    }
}
