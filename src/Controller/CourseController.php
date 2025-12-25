<?php

namespace App\Controller;

use App\Entity\Course;
use App\Entity\Enrollment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/courses')]
class CourseController extends AbstractController
{
    #[Route('/', name: 'courses')]
    public function index(EntityManagerInterface $em): Response
    {
        $courses = $em->getRepository(Course::class)->findBy(['isPublished' => true]);
        return $this->render('course/index.html.twig', ['courses' => $courses]);
    }

    #[Route('/show/{id}', name: 'course_show')]
    public function show(Course $course, EntityManagerInterface $em): Response
    {
        $enrollment = $em->getRepository(Enrollment::class)->findOneBy([
            'student' => $this->getUser(),
            'course' => $course
        ]);

        return $this->render('course/show.html.twig', [
            'course' => $course,
            'enrollment' => $enrollment
        ]);
    }
    
}
