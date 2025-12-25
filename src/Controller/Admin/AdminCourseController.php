<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Entity\Section;
use App\Form\CourseType;
use App\Form\SectionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/courses')]
class AdminCourseController extends AbstractController
{
    // =========================
    // LIST + CREATE COURSE
    // =========================
    #[Route('/', name: 'admin_courses')]
    public function index(EntityManagerInterface $em, Request $request): Response
    {
        $course = new Course();
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $course->setCreatedBy($this->getUser());
            $em->persist($course);
            $em->flush();

            return $this->redirectToRoute('admin_courses');
        }

        return $this->render('admin/course/index.html.twig', [
            'courses' => $em->getRepository(Course::class)->findAll(),
            'form' => $form->createView(),
        ]);
    }

    // =========================
    // SHOW COURSE (SECTIONS)
    // =========================
    #[Route('/{id}', name: 'admin_course_show', methods: ['GET'])]
    public function show(Course $course): Response
    {
        return $this->render('admin/course/show.html.twig', [
            'course' => $course,
        ]);
    }

    // =========================
    // EDIT COURSE
    // =========================
    #[Route('/{id}/edit', name: 'admin_course_edit')]
    public function edit(Course $course, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('admin_courses');
        }

        return $this->render('admin/course/edit.html.twig', [
            'form' => $form->createView(),
            'course' => $course,
        ]);
    }

    // =========================
    // DELETE COURSE (POST ONLY)
    // =========================
    #[Route('/{id}/delete', name: 'admin_course_delete', methods: ['POST'])]
    public function delete(
        Course $course,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $course->getId(), $request->request->get('_token'))) {
            $em->remove($course);
            $em->flush();
        }

        return $this->redirectToRoute('admin_courses');
    }

    // =========================
    // ADD SECTION TO COURSE
    // =========================
    #[Route('/{id}/sections/new', name: 'admin_section_new')]
    public function addSection(
        Course $course,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $section = new Section();
        $section->setCourse($course);

        $form = $this->createForm(SectionType::class, $section);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($section);
            $em->flush();

            return $this->redirectToRoute('admin_course_show', [
                'id' => $course->getId(),
            ]);
        }

        return $this->render('section/new.html.twig', [
            'form' => $form->createView(),
            'course' => $course,
        ]);
    }
}
