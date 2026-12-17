<?php

namespace Controllers;

use Core\Controller;
use Models\Aluno;
use Models\Curso;

class HomeController extends Controller {

    public function __construct()
    {
        parent::__construct();

        $dados = array(
            'info' => array()
        );

        $aluno = new Aluno();

        if (! $aluno->isLogged()) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }

        $aluno->setAluno($_SESSION['lgaluno']);
        $dados['info'] = $aluno;

        $this->loadTemplate('header', $dados);
    }

    public function index() {
        $dados = [
            'cursos' => array()
        ];


        $cursos = new Curso();
        $dados['cursos'] = $cursos->getCursosDoAluno($aluno->getId());

        $this->loadView('home', $dados);
    }

    public function __destruct()
    {
        $this->loadTemplate('footer');
    }

}
