<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Adicione estas rotas ANTES do return $routes;

// Rota simples
$routes->get('sobre', 'Home::sobre');

// Rota com parâmetro
$routes->get('saudacao/(:segment)', 'Home::saudacao/$1');

// CRUD de Alunos
$routes->get('alunos', 'Alunos::index');
$routes->get('alunos/novo', 'Alunos::novo');
$routes->post('alunos/salvar', 'Alunos::salvar');

// API RESTful
$routes->get('api/alunos', 'Api::listarAlunos');
$routes->get('api/aluno/(:num)', 'Api::buscarAluno/$1');
