<?php

namespace Controllers;

use Core\Controller;
use Models\Aluno;
use Models\Curso;
use Models\Modulos;

class CursosController extends Controller {

    public function __construct()
    {
        parent::__construct();

        $dados = array(
            'info' => array()
        );

        $aluno = new Aluno();

        if (! $aluno->isLogged())
            $this->sendTo('login');

        $aluno->setAluno($_SESSION['lgaluno']);
        $dados['info'] = $aluno;

        $this->loadTemplate('header', $dados);
    }

    public function index() 
    {
        $this->sendTo();
    }

    public function __destruct()
    {
        $this->loadTemplate('footer');
    }

    public function acessar($id)
    {
        $dados = array(
            'info' => array(),
            'curso' => array(),
            'modulos' => array()
        );

        $aluno = new Aluno();
        $aluno->setAluno($_SESSION['lgaluno']);

        if ($aluno->isInscrito($id)) {

            $curso = new Curso();
            $curso->setCurso($id);
            $dados['curso'] = $curso;

            $modulos = new Modulos();
            $dados['modulos'] = $modulos->getModulos($id);

            $this->loadView('curso_entrar', $dados);
        } else
            $this->sendTo();
        

    }

}
