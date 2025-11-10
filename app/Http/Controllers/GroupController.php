<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;

class GroupController extends Controller
{
    public function index(){
        $groups = Group::all(); //Select*from groups
        return view('groups.index', compact('groups'));
    }

    public function create(){
        return view('groups.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string|max:255|unique:groups,name',
        ]);
        Group::create([
         'name'=>$request->name,
        ]);    
        return redirect()->route('groups.index')->with('success', 'Grupo agregado exitosamente');
    }
    public function edit($id){
        $group = Group::findOrFail($id);//Select * from groups where id=$id
        return view('groups.edit', compact('group'));
    }
    public function update(Request $request, $id){
        $request->validate([
            'name'=>'required|string|max:255|unique:groups,name'
        ]);
        $group = Group::findOrFail($id);
        $group->name = $request->name;
        $group->save();
        return redirect()->route('groups.index')->with('success', 'Grupo actualizado correctamente');
    }

    public function delete($id){
        $group = Group::findOrFail($id);
        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Grupo eliminado correctamente');
    }
    
}