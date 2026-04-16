<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contactos;

class AgendaController extends Controller
{
    public function index(){
        $contactos = Contactos::all();
        return View('agenda.index', compact('contactos'));
    }
}
