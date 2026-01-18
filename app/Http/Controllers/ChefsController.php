<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChefsController extends Controller
{

    public $arrayChefs = [

        ['name' => 'Giorgio', 'surname'=> 'Pastrocchi', 'description' => 'Cuoco di Mapazzoni' ],
        ['name' => 'Pippo', 'surname'=> 'Minestroni', 'description' => 'Tre stelle Michelin per le zuppe' ],
        ['name' => 'Franco', 'surname'=> 'Stuzzichelli', 'description' => 'Il re degli antipasti' ],
        ['name' => 'Alberto', 'surname'=> 'Castronella', 'description' => 'Il re della pasticceria' ],
        
    ];

    public function aboutUs(){
        return view('/Chefs.chefs', ['chefs' => $this->arrayChefs]);
    }
}
