<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
 

class ContactController extends Controller
{
   public function index(){
    $contacts = Contact::with(['group', 'phones'])->latest()->get();
    return view ('contacts.index', compact('contacts'));
   }
   public function create(){
      $groups = Group::all();
      return view ('contacts.create', compact('groups'));
   }
    public function store(Request $request){
      $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'nullable|email|max:255|unique:contacts,email',
         'address' => 'nullable|string|max:500',
         'group'=> 'required|exists:groups,id',
         'phones.*' => 'required|string|max:20',
      ]);
      $contact = Contact::create([
         'name' => $request->name,
         'email' => $request->email,
         'address' => $request->address,
         'is_group' => $request->group,
      ]);
      try{
         foreach($request->phones as $phone){
            $contact->phones()->create(['number' => $phone]);
         }
         return redirect()->route('contacts.index')->with('success', 'Contacto creado correctamente');
      } catch (\Exception $e){
         return back()->with(['phones' =>'Error al guardar los numeros de telefono']);
   }}
    public function edit($id){
        $groups = Group::all();
        $contact = Contact::with('phones')->findOrFail($id);
        return view('contacts.edit', compact('groups', 'contact'));

   }
    public function update(Request $request, $id){
    $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'nullable|email|max:255|unique:contacts,email',
         'address' => 'nullable|string|max:500',
         'group'=> 'required|exists:groups,id',
         'phones.*' => 'required|string|max:20',
      ]);
      $contact = Contact::findOrFail($id);
      $contact->update([
         'name' => $request->name,
         'email' => $request->email,
         'address' => $request->address,
         'is_group' => $request->group,
      ]);
      try{
      $contact->phones()->delete();
      foreach($request->phones as $phone){
         $contact->phones()->create(['number' => $phone]);
      }
      return redirect()->route('contacts.index')->with('success', 'Contacto actualizado correctamente');
      } catch (\Exception $e) {
         return back()->with(['phones' =>'Error al actualizar los numeros de telefono']);
      }
   }
   public function delete($id){
    $contact = Contact::findOrFail($id);
    $contact->delete();
    return redirect()->route('contacts.index')->with('success','Contacto eliminado correctamente');
   }
   public function show($id){
      $contact = Contact::with('group')->findOrFail($id);
      $phones = DB::table('phones')->where('id_contact', $id)->get();
      return view('contacts.show', compact('contact','phones'));
   }
}