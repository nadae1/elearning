<?php

namespace App\Controller;

use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Admin;
use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Security\EmailVerifier;
use App\Security\SecurityControllerAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class RegistrationController extends AbstractController
{
    public function __construct(private EmailVerifier $emailVerifier) {}

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        Security $security,
        EntityManagerInterface $entityManager
    ): Response {

        $user = new Student(); 
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        // Check email exists BEFORE flushing
        if ($form->isSubmitted()) {
            $email = $form->get('email')->getData();

            if ($entityManager->getRepository(User::class)->findOneBy(['email' => $email])) {
                $this->addFlash('error', 'Email already exists!');
                return $this->redirectToRoute('app_register');
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {

            $userType = $form->get('userType')->getData();

            if ($userType === 'teacher') {
                $user = new Teacher();
            } elseif ($userType === 'admin') {
                $user = new Admin();
            } else {
                $user = new Student();
            }

            // Common fields
            $user->setFirstName($form->get('firstName')->getData());
            $user->setLastName($form->get('lastName')->getData());
            $user->setEmail($form->get('email')->getData());

            // Dynamic fields + ROLES
            if ($user instanceof Student) {
                $user->setLevel($form->get('level')->getData());
                $user->setRoles(['ROLE_STUDENT']);
            } elseif ($user instanceof Teacher) {
                $user->setSpeciality($form->get('speciality')->getData());
                $user->setRoles(['ROLE_TEACHER']);
            } elseif ($user instanceof Admin) {
                $user->setRoles(['ROLE_ADMIN']);
            }

            // Password hashing
            $user->setPassword(
                $userPasswordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            $entityManager->persist($user);
            $entityManager->flush();

            // Send email verification
            $this->emailVerifier->sendEmailConfirmation(
                'app_verify_email',
                $user,
                (new TemplatedEmail())
                    ->from(new Address('bourchadanada53@gmail.com', 'AddMe'))
                    ->to($user->getEmail())
                    ->subject('Confirm your Email')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );

            return $security->login($user, SecurityControllerAuthenticator::class, 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route('/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request, TranslatorInterface $translator): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        try {
            $this->emailVerifier->handleEmailConfirmation($request, $this->getUser());
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash('verify_email_error', $translator->trans($exception->getReason()));
            return $this->redirectToRoute('app_register');
        }

        $this->addFlash('success', 'Email verified successfully!');
        return $this->redirectToRoute('app_login');
    }
}
