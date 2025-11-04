<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa; // <--- esto faltaba

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function viewVentas()
    {
        $empresa = Empresa::first(); // Trae la primera empresa
        return view('viewventas', compact('empresa'));
    }

 public function index(Request $request)
    {
        $empresa = Empresa::first();

        // Si no existe, crear registro vacío
        if(!$empresa){
            $empresa = Empresa::create([
                'nombre_empresa' => '',
                'pais' => '',
                'departamento' => '',
                'municipio' => '',
                'direccion' => '',
                'correo' => '',
                'telefono' => '',
                'fax' => '',
                'pagina_web' => '',
                'moneda' => '',
                'nit' => '',
                'gerente' => '',
                'logo' => null
            ]);
        }

        return response()->json($empresa);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $empresa = Empresa::findOrFail($id);

        $data = $request->only([
            'nombre_empresa', 'pais', 'departamento', 'municipio', 'direccion',
            'correo', 'telefono', 'fax', 'pagina_web', 'moneda', 'nit', 'gerente'
        ]);

        if($request->hasFile('logo')){
            $file = $request->file('logo');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/logos', $filename);
            $data['logo'] = 'storage/logos/'.$filename;
        }

        $empresa->update($data);

        return redirect()->back()->with('success', 'Información de la empresa actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
