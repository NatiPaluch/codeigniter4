<?php

namespace App\Controllers;

class Api extends BaseController
{
    // Listar alunos (API)
    public function listarAlunos()
    {
        $alunos = [
            ['id' => 1, 'nome' => 'Ana Silva', 'idade' => 22],
            ['id' => 2, 'nome' => 'Carlos Santos', 'idade' => 24],
            ['id' => 3, 'nome' => 'Mariana Oliveira', 'idade' => 21]
        ];
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $alunos,
            'total' => count($alunos)
        ]);
    }
    
    // Buscar aluno específico
    public function buscarAluno($id)
    {
        $aluno = ['id' => $id, 'nome' => 'Aluno ' . $id, 'idade' => 20 + $id];
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $aluno
        ]);
    }
}