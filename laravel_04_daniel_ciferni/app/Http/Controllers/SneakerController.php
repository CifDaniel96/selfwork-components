<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SneakerController extends Controller
{
   public $sneakers = [
        [
            'id' => 1,
            'brand' => 'Nike',
            'model' => 'Dunk Low',
            'caption' => 'Iconica sneaker streetwear, versatile e minimale.',
            'description' => 'La Nike Dunk Low è una silhouette iconica nata sui parquet e diventata un simbolo street. Questa colorway punta su linee pulite e materiali che bilanciano comfort e struttura: tomaia ben sostenuta, suola stabile e un fit che resta comodo anche dopo ore. È la sneaker “easy to style” per eccellenza: sta bene con denim, cargo e outfit più puliti, senza rubare la scena ma dando sempre quel tocco premium. Ideale se vuoi una scarpa che funziona in ogni contesto, dalla città alle serate.',
            'image' => 'https://static.nike.com/a/images/t_default/7eca899b-f236-4415-bd72-87e93ba188cf/NIKE+DUNK+LOW+RETRO.png'

        ],
        [
            'id' => 2,
            'brand' => 'Nike',
            'model' => 'Air Force 1',
            'caption' => 'Un classico senza tempo, simbolo della cultura urban.',
            'description' => 'La Nike Air Force 1 è un classico assoluto: pulita, solida, riconoscibile al primo sguardo. In total white diventa la definizione di “essential”: sta bene con tutto e fa sempre effetto ordinato. La tomaia è resistente, la suola è stabile e l’ammortizzazione rende la camminata morbida, anche nelle giornate lunghe. È la sneaker che non passa mai di moda: semplice fuori, ma con una presenza che si nota. Se vuoi una base perfetta su cui costruire qualsiasi outfit, questa è la scelta più sicura.',
            'image' => 'https://static.nike.com/a/images/t_web_pdp_936_v2/f_auto/b7d9211c-26e7-431a-ac24-b0540fb3c00f/AIR+FORCE+1+%2707.png'
        ],
        [
            'id' => 3,
            'brand' => 'Nike',
            'model' => 'Air Jordan 1',
            'caption' => 'La sneaker che ha cambiato la storia.',
            'description' => 'La Air Jordan 1 è leggenda pura: una delle sneaker più influenti di sempre, con un design che unisce sport e cultura street. La colorway Black/Red è aggressiva e iconica, perfetta se vuoi una scarpa che si faccia notare senza essere “troppo”. La struttura alta sostiene la caviglia, la silhouette è decisa e la combinazione di colori rende ogni outfit più forte. È la sneaker ideale per chi vuole uno stile più bold, con l’energia Jordan sempre addosso.',
            'image' => 'https://static.nike.com/a/images/w_1280,q_auto,f_auto/06569bd0-a651-44f5-ad73-9f00d3e33e7b/air-jordan-1-chicago-dz5485-612-release-date.jpg'
        ],
    ];

    public function home(){
        return view ('welcome');
    }

    public function index(){
        return view('sneakers', ['sneakers'=>$this->sneakers]);

    }

    public function show($id)
{
    foreach ($this->sneakers as $sneaker) {
        if ($sneaker['id'] == $id) {
            return view('show', ['sneaker' => $sneaker]);
        }
    }

}

}
