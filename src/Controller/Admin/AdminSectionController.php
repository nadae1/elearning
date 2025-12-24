<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Entity\Section;
use App\Form\SectionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminSectionController extends AbstractController
{
    #[Route('/admin/course/{courseId}/section/new', name: 'admin_section_new')]
    public function new(
        Course $courseId,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $section = new Section();
        $section->setCourse($courseId);

        $form = $this->createForm(SectionType::class, $section);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // ✅ GESTION DU PDF (OPTIONNEL)
            $pdfFile = $form->get('pdf')->getData();

            if ($pdfFile) {
                $filename = uniqid().'.'.$pdfFile->guessExtension();
                $pdfFile->move(
                    $this->getParameter('kernel.project_dir') . '/public/uploads',
                    $filename
                );
                $section->setPdfPath($filename);
            }

            $em->persist($section);
            $em->flush();

            return $this->redirectToRoute('admin_course_show', [
                'id' => $courseId->getId()
            ]);
        }

        return $this->render('section/new.html.twig', [
            'form' => $form->createView(),
            'course' => $courseId,
        ]);
    }
}
