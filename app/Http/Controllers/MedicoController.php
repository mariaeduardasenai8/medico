<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index()
    {
        $medico = Medico::all();
        return response()->json($medico);
    }
    public function store(Request $request)
    {
        $medico = Medico::create([
        'nome_completo'=> $request->nome_completo,
        'especialidades'=> $request->especialidades,
        'CRM'=> $request->CRM,
        'CPF'=> $request->CPF,
        'Email'=> $request->email,
        'telefone'=> $request->telefone,
        'horario'=> $request->horario,
        ]);
        return response()->json($medico);
    }
    public function show()
    {
        $medico = Medico::all();
        if (!$medico){
            return response()->json(['Médico not found']);
        }
        return response()->json($medico);
    }
    public function delete()
    {
        $medico = Medico::all();
        return response()->json($medico);
    }

    }
    

