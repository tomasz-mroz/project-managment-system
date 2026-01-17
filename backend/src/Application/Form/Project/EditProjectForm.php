<?php

namespace App\Application\Form\Project;

use App\Application\CQRS\Command\Project\EditProject;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EditProjectForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => EditProject::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }

    public function getParent()
    {
        return CreateProjectForm::class;
    }
}
