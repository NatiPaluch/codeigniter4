<?php

namespace App\Controllers;

class Alunos extends BaseController
{
    // Listar alunos
    public function index()
    {
        $dados = [
            'titulo' => 'Lista de Alunos',
            'alunos' => [
                ['id' => 1, 'nome' => 'Ana Silva', 'curso' => 'Engenharia'],
                ['id' => 2, 'nome' => 'Carlos Santos', 'curso' => 'Medicina'],
                ['id' => 3, 'nome' => 'Mariana Oliveira', 'curso' => 'Direito']
            ]
        ];
        
        return view('alunos/index', $dados);
    }
    
    // Formulário novo aluno
    public function novo()
    {
        $dados = [
            'titulo' => 'Cadastrar Novo Aluno',
            'action' => '/alunos/salvar'
        ];
        
        return view('alunos/formulario', $dados);
    }
    
    // Salvar aluno (simulado)
    public function salvar()
    {
        // Simulando dados do formulário
        $nome = $this->request->getPost('nome');
        $curso = $this->request->getPost('curso');
        
        // Em um projeto real, salvaria no banco
        $mensagem = "Aluno '$nome' do curso '$curso' cadastrado com sucesso!";
        
        return redirect()->to('/alunos')->with('success', $mensagem);
    }
}