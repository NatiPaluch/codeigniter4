<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }
    
    public function sobre()
{
    $data = [
        'titulo' => 'Sobre o CodeIgniter 4',
        'vantagens' => [
            'Leve e rápido',
            'Curva de aprendizado suave',
            'Documentação excelente',
            'Ideal para APIs',
            'Compatível com PHP 7.4+'
        ]
    ];
    
    return view('sobre', $data);
}

public function saudacao($nome = 'Visitante')
{
    $data = [
        'titulo' => 'Saudação Personalizada',
        'nome' => esc(ucfirst($nome)),
        'hora' => date('H:i:s')
    ];
    
    return view('saudacao', $data);
}
}
