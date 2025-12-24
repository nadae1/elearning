<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\Course;
use App\Form\CourseType;

use App\Entity\Assignment;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class TeacherController extends AbstractController
{
    public function index(): Response
    {
        return $this->render('Home.html.twig');
    }

    #[Route('/teacher/assignment/new/{id}')]
public function addAssignment(Course $course, Request $request)
{
    $assignment = new Assignment();
    $assignment->setCourse($course);
    $assignment->setCreatedBy($this->getUser());
}


    
}
