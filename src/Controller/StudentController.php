<?php

namespace App\Controller;

use App\Repository\CourseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\AnnouncementRepository;
use App\Form\StudentProfileType;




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
        // hethi pour récupérer les certifs de l'étudiant
        return $this->render('student/certifs.html.twig', [
            'certifs' => [],
        ]); 
    }

    #[Route('/student/announcements', name: 'student_announcements')]
    public function announcements(AnnouncementRepository $announcementRepository): Response
    {
 $announcements = $announcementRepository->findBy(
        [],
        ['createdAt' => 'DESC']  // adapte au nom de ton champ de date
    );        return $this->render('student/announcements.html.twig', [
            'announcements' => $announcements,
        ]);
    }


    #[Route('/student/course/{id}', name: 'student_course_show')]
    public function showCourse(int $id, CourseRepository $courseRepository): Response
    {
        $course = $courseRepository->find($id);

        if (!$course) {
            throw $this->createNotFoundException('Course not found');
        }

        // hethi pour vérifier que l'étudiant a bien accès au cours (payé / inscrit)

        return $this->render('student/course_show.html.twig', [
            'course' => $course,
        ]);
    }


   #[Route('/student/course/{id}/subscribe', name: 'student_course_subscribe', methods: ['POST'])]
public function subscribe(int $id, CourseRepository $courseRepository, EntityManagerInterface $em): Response {
    $course = $courseRepository->find($id);

    if (!$course) {
        throw $this->createNotFoundException('Course not found');
    }

    $user = $this->getUser();
    if (!$user) {
        return $this->redirectToRoute('app_login');
    }

    // Si déjà inscrit, on ne fait rien
    if ($user->getCourses()->contains($course)) {
        $this->addFlash('info', 'Vous êtes déjà inscrit à ce cours.');
        return $this->redirectToRoute('student_course_show', ['id' => $id]);
    }

    $user->addCourse($course);
    $em->flush();

    $this->addFlash('success', 'Vous êtes maintenant inscrit à ce cours !');

    return $this->redirectToRoute('student_course_show', ['id' => $id]);
}



    // Routes mta3 el favoris
    
#[Route('/student/course/{id}/favorite', name: 'student_course_favorite', methods: ['POST'])]
public function addFavorite(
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

    $user->addFavoriteCourse($course);
    $em->flush();

    $this->addFlash('success', 'Cours ajouté aux favoris.');

    return $this->redirectToRoute('student_course_show', ['id' => $id]);
}

#[Route('/student/course/{id}/favorite/remove', name: 'student_course_favorite_remove', methods: ['POST'])]
public function removeFavorite(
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

    $user->removeFavoriteCourse($course);
    $em->flush();

    $this->addFlash('success', 'Cours retiré des favoris.');

    return $this->redirectToRoute('student_course_show', ['id' => $id]);
}

//page des cours favoris
#[Route('/student/favorites', name: 'student_favorites')]
public function favorites(): Response
{
    $user = $this->getUser();
    if (!$user) {
        return $this->redirectToRoute('app_login');
    }

    return $this->render('student/favorites.html.twig', [
        'favorites' => $user->getFavoriteCourses(),
    ]);
}

#[Route('/student/profile', name: 'student_profile')]
public function profile(Request $request): Response
{
    $user = $this->getUser();
    if (!$user) {
        return $this->redirectToRoute('app_login');
    }

    $coursesCount = $user->getCourses()->count();
    $certifsCount = method_exists($user, 'getCertifs')
        ? $user->getCertifs()->count()
        : 0;
    $estimatedTimeHours = $coursesCount * 5;

    $form = $this->createForm(StudentProfileType::class, $user);

    return $this->render('student/profile.html.twig', [
        'user'          => $user,
        'coursesCount'  => $coursesCount,
        'certifsCount'  => $certifsCount,
        'estimatedTime' => $estimatedTimeHours,
        'form'          => $form->createView(),
    ]);
}


#[Route('/student/profile/edit', name: 'student_profile_edit')]
public function editProfile(Request $request, EntityManagerInterface $em): Response
{
    $user = $this->getUser();
    if (!$user) {
        return $this->redirectToRoute('app_login');
    }

    $form = $this->createForm(StudentProfileType::class, $user);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        $this->addFlash('success', 'Profil mis à jour avec succès.');

        return $this->redirectToRoute('student_profile');
    }

    // si on arrive ici sans soumission valide, on réaffiche la page de profil
    // en recréant les stats
    $coursesCount = $user->getCourses()->count();
    $certifsCount = method_exists($user, 'getCertifs')
        ? $user->getCertifs()->count()
        : 0;
    $estimatedTimeHours = $coursesCount * 5;

    return $this->render('student/profile.html.twig', [
        'user'          => $user,
        'coursesCount'  => $coursesCount,
        'certifsCount'  => $certifsCount,
        'estimatedTime' => $estimatedTimeHours,
        'form'          => $form->createView(),
    ]);
}

}
