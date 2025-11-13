<?php

namespace app\Http\Controllers;

use Illuminate\Http\Request;
use app\Http\Class\RPG\character;
use app\Http\Class\RPG\item;
use app\Http\Class\RPG\villan;
use app\Http\Class\RPG\player;
use Illuminate\View\View;

class RPGController extends Controller
{
    public function simularCombate(): View
    {
        $heroi = new Jogador('Gandalf', 200, 30);
        $cajado = new Arma('Cajado Mágico', 5.0, 50);
        $orc = new Vilao('Orc Maligno', 60, 10, 'Orc', 25);

        $heroi->equiparItem($cajado);
        $resultado = $heroi->atacar();
        $dano_monstro = 70;
        $resultado_dano = $orc->receberDano($dano_monstro);
        $solta_item = $orc->soltarItem();

        return view(view: 'combate', data:[
            'heroi_nome' => $heroi->getNome (),
            'status_ataque' => $resultado,
            'status_orc' => $resultado_dano,
            'status_loot' => $solta_item
        ]);
    }
}
?>