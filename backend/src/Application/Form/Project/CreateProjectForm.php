<?php

namespace App\Application\Form\Project;

use App\Application\CQRS\Command\Project\CreateProject;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CreateProjectForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('name', TextType::class)
            ->add('startDate', DateTimeType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd\'T\'HH:mm:ss',
                'html5' => true,
            ])
            ->add('endDate', DateTimeType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd\'T\'HH:mm:ss',
                'html5' => true,
            ])
            ->add('status', TextType::class)
            ->add('priority', TextType::class)
            ->add('description', TextType::class, [
                'required' => false,
            ]);
            ->add('users',CollectionType::class, [
                'entry_type' => UsersType::class,
                'allow_add' => true,
            ])
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => CreateProject::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }
}
