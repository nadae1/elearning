<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class StudentController extends AbstractController
{
    #[Route('/student/home', name: 'student_home')]
    public function home(): Response
    {
        return $this->render('home/StudentHome.html.twig');
    }
}
