<?php

namespace App\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;



// src/Form/SectionType.php
class SectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
          ->add('title')
          ->add('position')
          ->add('pdf', FileType::class, [
              'mapped'=>false,
              'constraints'=>[
                  new File(['mimeTypes'=>['application/pdf']])
              ]
          ]);
    }
}
