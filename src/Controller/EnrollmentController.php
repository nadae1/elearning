<?php

namespace App\Controller;

use App\Entity\Course;
use App\Entity\Enrollment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/enroll')]
class EnrollmentController extends AbstractController
{
    #[Route('/{id}', name: 'course_enroll')]
    public function enroll(Course $course, EntityManagerInterface $em)
    {
        $enrollment = new Enrollment();
        $enrollment->setStudent($this->getUser());
        $enrollment->setCourse($course);

        $em->persist($enrollment);
        $em->flush();

        return $this->redirectToRoute('course_show', ['id' => $course->getId()]);
    }
}
