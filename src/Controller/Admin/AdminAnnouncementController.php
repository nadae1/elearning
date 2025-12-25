<?php

namespace App\Controller\Admin;

use App\Entity\Announcement;
use App\Form\AnnouncementType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/announcement')]
class AdminAnnouncementController extends AbstractController
{
    #[Route('/', name: 'admin_announcements')]
    public function index(EntityManagerInterface $em): Response
    {
        $announcements = $em->getRepository(Announcement::class)->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/announcement/index.html.twig', [
            'announcements' => $announcements,
        ]);
    }

    #[Route('/new', name: 'admin_announcement_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $announcement = new Announcement();
        $form = $this->createForm(AnnouncementType::class, $announcement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $announcement->setCreatedBy($this->getUser());

            // Gestion de l'image
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $filename = uniqid() . '.' . $imageFile->guessExtension();
                $imageFile->move($this->getParameter('announcements_images_dir'), $filename);
                $announcement->setImage($filename);
            }

            $em->persist($announcement);
            $em->flush();

            $this->addFlash('success', 'Annonce publiée avec succès.');
            return $this->redirectToRoute('admin_announcements');
        }

        return $this->render('admin/announcement/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_announcement_edit')]
    public function edit(Announcement $announcement, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AnnouncementType::class, $announcement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $filename = uniqid() . '.' . $imageFile->guessExtension();
                $imageFile->move($this->getParameter('announcements_images_dir'), $filename);
                $announcement->setImage($filename);
            }
            $em->flush();
            $this->addFlash('success', 'Annonce mise à jour avec succès.');
            return $this->redirectToRoute('admin_announcements');
        }

        return $this->render('admin/announcement/edit.html.twig', [
            'form' => $form->createView(),
            'announcement' => $announcement,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_announcement_delete', methods: ['POST'])]
    public function delete(Announcement $announcement, EntityManagerInterface $em): Response
    {
        $em->remove($announcement);
        $em->flush();

        $this->addFlash('success', 'Annonce supprimée avec succès.');
        return $this->redirectToRoute('admin_announcements');
    }
}
