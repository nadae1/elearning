<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\Teacher;
use App\Entity\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/teachers')]
class AdminTeacherController extends AbstractController
{
    #[Route('/', name: 'admin_teachers')]
    public function index(EntityManagerInterface $em): Response
    {
        $teachers = $em->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%"ROLE_TEACHER"%')
            ->getQuery()
            ->getResult();

        return $this->render('admin/teacher/index.html.twig', [
            'teachers' => $teachers,
        ]);
    }

    #[Route('/course/{id}/remove', name: 'admin_teacher_remove_course', methods: ['POST'])]
    public function removeCourse(
        Course $course,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if ($this->isCsrfTokenValid('remove_teacher_'.$course->getId(), $request->request->get('_token'))) {
            $course->setCreatedBy(null);
            $em->flush();
        }

        return $this->redirectToRoute('admin_teachers');
    }

    #[Route('/admin/teachers', name: 'admin_teachers')]
    public function listTeachers(EntityManagerInterface $em): Response
    {
        // Récupère tous les enseignants
        $teachers = $em->getRepository(Teacher::class)->findAll();

        // Préparer les cours assignés à chaque teacher
        $teacherCourses = [];
        foreach ($teachers as $teacher) {
            $teacherCourses[$teacher->getId()] = $em->getRepository(Course::class)->findBy(['teacher' => $teacher]);
        }

        return $this->render('admin/teacher/index.html.twig', [
            'teachers' => $teachers,
            'teacherCourses' => $teacherCourses,
        ]);
    }

    #[Route('/admin/teacher/{teacherId}/course/{courseId}/remove', name: 'teacher_remove_course', methods: ['POST'])]
    public function removeTeacherFromCourse(int $teacherId, int $courseId, EntityManagerInterface $em): Response
    {
        $course = $em->getRepository(Course::class)->find($courseId);
        if ($course && $course->getTeacher() && $course->getTeacher()->getId() === $teacherId) {
            $course->setTeacher(null);
            $em->flush();
            $this->addFlash('success', 'Teacher removed from course successfully.');
        } else {
            $this->addFlash('error', 'Unable to remove teacher from this course.');
        }

        return $this->redirectToRoute('admin_teachers');
    }

}
