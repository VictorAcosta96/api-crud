<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\NoteResource;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteController extends Controller
{
    public function index(): JsonResource
    {

        // return response()->json(Note::all());
        //usando NoteResource::colection para mostrar una coleccion de recursos
        return NoteResource::collection(Note::all());
    }


    public function store(NoteRequest $request): JsonResponse
    {
        $note = Note::create($request->all());
        return response()->json([
            'success' => true,
            'data' => new NoteResource($note)
            ], 201);
    }


    public function show(Note $note): JsonResource
    {
        // return response()->json($note);
        // generamos un NoteResource para mostrar un recurso individual
        return new NoteResource($note);
    }


    public function update(NoteRequest $request, Note $note): JsonResponse
    {
        $note->update($request->all());
        return response()->json([
            'success' => true,
            'data' => new NoteResource($note)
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
