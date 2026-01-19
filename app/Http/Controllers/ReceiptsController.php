<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReceiptsController extends Controller
{


    public $arrayReceipts = [
        [
            'nome' => 'Spaghetti alla Carbonara',
            'tipo-piatto' => 'Primo',
            'descrizione' => 'Classico piatto romano con uova, guanciale e pecorino.',
            'ingredients' => 'Spaghetti, uova, guanciale, pecorino romano, pepe',
            'svolgimento' => 'Cuoci la pasta, rosola il guanciale, unisci uova e pecorino, poi manteca con la pasta calda.'
        ],
        [
            'nome' => 'Risotto ai Funghi',
            'tipo-piatto' => 'Primo',
            'descrizione' => 'Risotto cremoso con funghi porcini.',
            'ingredients' => 'Riso, funghi porcini, brodo, burro, parmigiano',
            'svolgimento' => 'Tosta il riso, aggiungi i funghi e il brodo poco per volta, manteca con burro e parmigiano.'
        ],
        [
            'nome' => 'Insalata Caprese',
            'tipo-piatto' => 'Antipasto',
            'descrizione' => 'Insalata fresca con pomodoro, mozzarella e basilico.',
            'ingredients' => 'Pomodori, mozzarella, basilico, olio EVO, sale',
            'svolgimento' => 'Taglia pomodori e mozzarella, alternali nel piatto, condisci con olio e sale.'
        ],
        [
            'nome' => 'Pollo al Curry',
            'tipo-piatto' => 'Secondo',
            'descrizione' => 'Bocconcini di pollo in salsa al curry cremosa.',
            'ingredients' => 'Pollo, curry, panna, cipolla, olio',
            'svolgimento' => 'Soffriggi la cipolla, aggiungi il pollo, poi curry e panna, lascia cuocere finché cremoso.'
        ],
        [
            'nome' => 'Tiramisù',
            'tipo-piatto' => 'Dolce',
            'descrizione' => 'Dolce al cucchiaio con mascarpone, caffè e cacao.',
            'ingredients' => 'Mascarpone, uova, savoiardi, caffè, cacao',
            'svolgimento' => 'Alterna strati di savoiardi imbevuti e crema al mascarpone, poi spolvera di cacao.'
        ]
    ];

    public function receiptsList(){

        return view('/Receipts.receipts', ['receipts' => $this->arrayReceipts]);
    }

    public function receiptDetail($name){

        foreach($this->arrayReceipts as $receipt){
            if($name == $receipt['nome']){
                return view('Receipts.receipt-detail', ['receiptDetail'=>$receipt]);
            }
        }

    }
}
