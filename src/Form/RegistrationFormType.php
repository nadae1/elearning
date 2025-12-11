<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\IsTrue;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Common fields
            ->add('firstName', TextType::class, [
                'label' => 'First Name',
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Last Name',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
            ])
            
            // User type selector (mapped false, not tied to entity)
            ->add('userType', ChoiceType::class, [
                'label' => 'Register As',
                'mapped' => false,
                'choices' => [
                    'Student' => 'student',
                    'Teacher' => 'teacher',
                ],
                'placeholder' => 'Register as:',
                'expanded' => true,
                'multiple'=>false,
            ])

            // Student-specific field (optional)
            ->add('level', TextType::class, [
                'label' => 'Level (for students)',
                'required' => false,
                'mapped' => false, // handled dynamically in controller
            ])

            // Teacher-specific field (optional)
            ->add('speciality', TextType::class, [
                'label' => 'Speciality (for teachers)',
                'required' => false,
                'mapped' => false, // handled dynamically in controller
            ])

            // Password
            ->add('plainPassword', PasswordType::class, [
                'mapped' => false, // handled manually
                'label' => 'Password',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please enter a password',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Your password must be at least {{ limit }} characters',
                    ]),
                ],
            ])

            // Agree Terms checkbox
            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false, // not stored in database
                'label' => 'I agree to the terms and conditions',
                'constraints' => [
                    new IsTrue([
                        'message' => 'You must agree to the terms.',
                    ]),
                ],
            ])

            // Submit button
            ->add('submit', SubmitType::class, [
                'label' => 'Register',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // No data_class because the entity is dynamic (Student/Teacher/Admin)
            'data_class' => null,
        ]);
    }
}
