<?php

namespace App\Controller\Student;

use App\Entity\Course;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\Routing\Annotation\Route;

#[Route('/student/course')]
class StudentCourseController extends AbstractController
{
    #[Route('/{id}', name:'student_course_show')]
    public function show(Course $course)
    {
        return $this->render('student/course/show.html.twig', compact('course'));
    }
}
