<?php

namespace App\Controller;

use App\Entity\Course;
use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

#[Route('/courses')]
class CourseController extends AbstractController
{
    #[Route('/', name: 'courses')]
    public function index(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        // Selon le rôle, récupérer les cours
        if (in_array('ROLE_ADMIN', $user->getRoles()) || in_array('ROLE_TEACHER', $user->getRoles())) {
            $courses = $em->getRepository(Course::class)->findBy(['creator' => $user]);
        } else { // Student
            $courses = $user->getCourses(); // relation ManyToMany
        }

        return $this->render('course/index.html.twig', [
            'courses' => $courses,
            'user' => $user,
        ]);
    }

    #[Route('/new', name: 'course_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!in_array('ROLE_ADMIN', $user->getRoles()) && !in_array('ROLE_TEACHER', $user->getRoles())) {
            throw $this->createAccessDeniedException('You cannot create a course.');
        }

        $course = new Course();

        $form = $this->createFormBuilder($course)
            ->add('title', TextType::class, ['label' => 'Course Title'])
            ->add('description', TextType::class, ['label' => 'Description'])
            ->add('save', SubmitType::class, ['label' => 'Create Course'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $course->setCreator($user);
            $em->persist($course);
            $em->flush();

            $this->addFlash('success', 'Course created successfully.');
            return $this->redirectToRoute('courses');
        }

        return $this->render('course/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/enroll/{id}', name: 'course_enroll')]
    public function enroll(Course $course, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!in_array('ROLE_STUDENT', $user->getRoles())) {
            throw $this->createAccessDeniedException('Only students can enroll.');
        }

        if ($course->getStudents()->contains($user)) {
            $this->addFlash('info', 'You are already enrolled in this course.');
        } else {
            $course->addStudent($user);
            $em->persist($course);
            $em->flush();

            $this->addFlash('success', 'You are now enrolled in the course.');
        }

        return $this->redirectToRoute('courses');
    }
}
