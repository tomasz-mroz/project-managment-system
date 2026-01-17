<?php

namespace App\Application\Form\Documentation;

use App\Application\CQRS\Command\Documentation\EditDocumentation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EditDocumentationForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => EditDocumentation::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }

    public function getParent()
    {
        return CreateDocumentationForm::class;
    }
}
