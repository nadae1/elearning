<?php
// src/Controller/TeacherController.php

namespace App\Controller;

use App\Entity\Course;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CourseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/teacher')]
class TeacherController extends AbstractController
{
   #[Route('/home', name: 'teacher_home')]
    public function home(CourseRepository $courseRepository): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $publishedCourses = $courseRepository->createQueryBuilder('c')
            ->andWhere('c.isPublished = :published')
            ->setParameter('published', true)
            ->orderBy('c.id', 'DESC')
            ->getQuery()
            ->getResult();

        $myCourses = $user->getAssignedCourses();

        return $this->render('home/TeacherHome.html.twig', [
            'publishedCourses' => $publishedCourses,
            'myCourses'        => $myCourses,
        ]);
    }

    #[Route('/course/{id}', name: 'teacher_course_show', requirements: ['id' => '\d+'])]
    public function showCourse(Course $course): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // On montre les sections + bouton de demande
        return $this->render('Teacher/course_show.html.twig', [
            'course' => $course,
        ]);
    }

     #[Route('/course/{id}/request-assignment', name: 'teacher_course_request_assignment', methods: ['POST'])]
    public function requestAssignment(Course $course, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Ici tu pourrais créer une entité RequestCourseAssignment (workflow “demande”).
        // Pour simplifier, on assigne directement le cours au teacher.

        if (!$course->getAssignedTeachers()->contains($user)) {
            $course->addAssignedTeacher($user);
            $em->flush();
            $this->addFlash('success', 'Vous êtes maintenant assigné à ce cours.');
        } else {
            $this->addFlash('info', 'Vous êtes déjà assigné à ce cours.');
        }

        return $this->redirectToRoute('teacher_home');
    }


    #[Route('/my-courses', name: 'teacher_my_courses')]
    public function myCourses(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        return $this->render('Teacher/my_courses.html.twig', [
            'myCourses' => $user->getAssignedCourses(),
        ]);
    }
}
