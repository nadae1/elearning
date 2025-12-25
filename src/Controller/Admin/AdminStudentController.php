<?php

namespace App\Controller\Admin;

use App\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/students')]
class AdminStudentController extends AbstractController
{
    // =========================
    // LIST STUDENTS
    // =========================
    #[Route('/', name: 'admin_students', methods: ['GET'])]
    public function listStudents(EntityManagerInterface $em): Response
    {
        $students = $em->getRepository(Student::class)->findAll();

        return $this->render('admin/student/index.html.twig', [
            'students' => $students,
        ]);
    }

    // =========================
    // DELETE STUDENT
    // =========================
    #[Route('/{id}/delete', name: 'admin_student_delete', methods: ['POST'])]
    public function deleteStudent(int $id, EntityManagerInterface $em): Response
    {
        $student = $em->getRepository(Student::class)->find($id);

        if ($student) {
            $em->remove($student);
            $em->flush();
            $this->addFlash('success', 'Student deleted successfully.');
        } else {
            $this->addFlash('error', 'Student not found.');
        }

        return $this->redirectToRoute('admin_students');
    }
}
