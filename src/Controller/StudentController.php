<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\Course;
use App\Entity\Enrollment;

use Symfony\Component\Routing\Annotation\Route;

class StudentController extends AbstractController
{
    #[Route('/student/home', name: 'student_home')]
    public function home(): Response
    {
        return $this->render('home/StudentHome.html.twig');
    }

    #[Route('/student/courses')]
public function courses(EntityManagerInterface $em)
{
    return $this->render('student/courses.html.twig', [
        'courses'=>$em->getRepository(Course::class)->findBy(['isPublished'=>true])
    ]);
}


#[Route('/student/enroll/{id}')]
public function enroll(Course $course, EntityManagerInterface $em)
{
    $enroll = new Enrollment();
    $enroll->setStudent($this->getUser());
    $enroll->setCourse($course);

    $em->persist($enroll);
    $em->flush();

    return $this->redirectToRoute('student_course_show',['id'=>$course->getId()]);
}

}
