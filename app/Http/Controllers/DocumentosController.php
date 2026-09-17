<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documentos;


class DocumentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Documentos::all(); //Modelo Documentos, chamando o método all() para retornar todos os registros da tabela documentos
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Documentos::create($request->all()); //Modelo Documentos, chamando o método create() para criar um novo registro na tabela documentos com os dados recebidos na requisição
        try {
            $documento = Documentos::create($request->all());
            return response()->json($documento, 201); // Retorna o documento criado com status 201 (Created)
        } catch (\Exception $e) {
            return response()->json(['sucess' => false,
            'error' => $e->getMessage()], 500); // Retorna um erro com status 400 (Bad Request) e a mensagem de erro
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Documentos::findOrFail($id); //Modelo Documentos, chamando o método findOrFail() para buscar um registro específico na tabela documentos pelo seu ID. Se não encontrar, retorna um erro 404
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $documento = Documentos::findOrFail($id); //Modelo Documentos, chamando o método findOrFail() para buscar um registro específico na tabela documentos pelo seu ID. Se não encontrar, retorna um erro 404
        return $documento->update($request->all()); //Atualiza o registro encontrado com os dados recebidos na requisição
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return Documentos::destroy($id); //Modelo Documentos, chamando o método destroy() para deletar um registro específico na tabela documentos pelo seu ID
    }
}
