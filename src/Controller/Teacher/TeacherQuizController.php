<?php
// src/Controller/Teacher/TeacherQuizController.php

namespace App\Controller\Teacher;

use App\Entity\Course;
use App\Entity\Quiz;
use App\Entity\Question;
use App\Entity\Answer;
use App\Form\QuizType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/teacher')]
class TeacherQuizController extends AbstractController
{
    #[Route('/course/{id}/quizzes', name: 'teacher_quiz_list')]
    public function list(Course $course): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        if (!$course->getAssignedTeachers()->contains($user)) {
            $this->addFlash('danger', 'Vous n’êtes pas autorisé à gérer les quiz de ce cours.');
            return $this->redirectToRoute('teacher_home');
        }

        return $this->render('Teacher/quiz_list.html.twig', [
            'course'  => $course,
            'quizzes' => $course->getQuizzes(),
        ]);
    }

    #[Route('/course/{id}/quiz/new', name: 'teacher_quiz_new')]
    #[Route('/course/{id}/quiz/{quizId}/edit', name: 'teacher_quiz_edit')]
    public function form(
        Course $course,
        Request $request,
        EntityManagerInterface $em,
        ?int $quizId = null
    ): Response {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        if (!$course->getAssignedTeachers()->contains($user)) {
            $this->addFlash('danger', 'Vous n’êtes pas autorisé à gérer les quiz de ce cours.');
            return $this->redirectToRoute('teacher_home');
        }

        if ($quizId) {
            $quiz = $em->getRepository(Quiz::class)->find($quizId);
            if (!$quiz || $quiz->getCourse() !== $course) {
                throw $this->createNotFoundException('Quiz introuvable.');
            }
        } else {
            $quiz = new Quiz();
            $quiz->setCourse($course);

            $question = new Question();
            $question->setText('Nouvelle question');

            for ($i = 1; $i <= 4; $i++) {
                $answer = new Answer();
                $answer->setText('Réponse ' . $i);
                $answer->setIsCorrect($i === 1);
                $question->addAnswer($answer);
            }

            $quiz->addQuestion($question);
        }

        $form = $this->createForm(QuizType::class, $quiz);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($quiz);
            $em->flush();

            $this->addFlash('success', 'Quiz enregistré avec succès.');
            return $this->redirectToRoute('teacher_quiz_list', ['id' => $course->getId()]);
        }

        return $this->render('Teacher/quiz_form.html.twig', [
            'course' => $course,
            'quiz'   => $quiz,
            'form'   => $form->createView(),
        ]);
    }
}
