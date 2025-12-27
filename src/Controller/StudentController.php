<?php

namespace App\Controller;

use App\Repository\CourseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Doctrine\ORM\EntityManagerInterface;



class StudentController extends AbstractController
{
    #[Route('/student/home', name: 'student_home')]
    public function home(Request $request, CourseRepository $courseRepository): Response
    {
        $keyword = $request->query->get('q', '');

        $courses = $courseRepository->searchPublishedByKeyword($keyword);

        return $this->render('home/StudentHome.html.twig', [
            'courses' => $courses,
            'search'  => $keyword,
        ]);
    }
    #[Route('/student/my-courses', name: 'student_my_courses')]
    public function myCourses(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // les cours viennent de la relation ManyToMany
        $myCourses = $user->getCourses();

        return $this->render('student/my_courses.html.twig', [
            'myCourses' => $myCourses,
        ]);
    }


    #[Route('/student/certifs', name: 'student_certifs')]
    public function certifs(): Response
    {
        // TODO: récupérer les certifs de l'étudiant
        return $this->render('student/certifs.html.twig', [
            'certifs' => [],
        ]);
    }

    #[Route('/student/announcements', name: 'student_announcements')]
    public function announcements(): Response
    {
        // TODO: récupérer les annonces ciblées pour l'étudiant
        return $this->render('student/announcements.html.twig', [
            'announcements' => [],
        ]);
    }

    #[Route('/student/profile', name: 'student_profile')]
    public function profile(): Response
    {
        // TODO: afficher les infos du profil étudiant
        return $this->render('student/profile.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/student/course/{id}', name: 'student_course_show')]
    public function showCourse(int $id, CourseRepository $courseRepository): Response
    {
        $course = $courseRepository->find($id);

        if (!$course) {
            throw $this->createNotFoundException('Course not found');
        }

        // TODO: vérifier que l'étudiant a bien accès au cours (payé / inscrit)

        return $this->render('student/course_show.html.twig', [
            'course' => $course,
        ]);
    }


    #[Route('/student/course/{id}/subscribe', name: 'student_course_subscribe', methods: ['POST'])]
    public function subscribe(
        int $id,
        CourseRepository $courseRepository,
        EntityManagerInterface $em
    ): Response {
        $course = $courseRepository->find($id);

        if (!$course) {
            throw $this->createNotFoundException('Course not found');
        }

        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // On suppose que le paiement est toujours OK
        // => on ajoute simplement le cours aux cours de l'étudiant
        $user->addCourse($course);
        $em->flush();

        $this->addFlash('success', 'Vous êtes maintenant inscrit à ce cours !');

        return $this->redirectToRoute('student_course_show', ['id' => $id]);
    }
}
