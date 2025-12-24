<?php

namespace App\Controller\Teacher;

use App\Entity\Course;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;


#[Route('/teacher/assignment')]
class TeacherAssignmentController extends AbstractController
{
    #[Route('/new/{id}', name:'teacher_assignment_new')]
    public function new(Course $course)
    {
        // assignment creation logic
    }
}
