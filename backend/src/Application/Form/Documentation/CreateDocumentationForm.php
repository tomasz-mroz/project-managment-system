<?php

namespace App\Application\Form\Documentation;


use App\Application\CQRS\Command\Documentation\CreateDocumentation;
use App\Application\Form\EmailType;
use App\Application\Form\DocumentationDetailType;
use App\Application\Form\Tag360\UsersType;
use App\Application\Form\Type\BooleanType;
use App\Domain\Entity\Dictionary;
use phpDocumentor\Reflection\Types\Boolean;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CreateDocumentationForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('documentationName', TextType::class)
            ->add('type', NumberType::class)
            ->add('endAt', DateTimeType::class, [
                'widget' => 'single_text',
                'html5' => false,
            ])
            ->add('startAt', DateTimeType::class, [
                'widget' => 'single_text',
                'html5' => false,
            ])
            ->add('shortContent', TextType::class)
            ->add('longContent', TextType::class)
            ->add('status', EntityType::class, [
                'class' => Dictionary::class,
            ])
            ->add('filenameShort', TextType::class)
            ->add('contentShort', TextType::class)
            ->add('filenameLong', TextType::class)
            ->add('contentLong', TextType::class)
            ->add('filenameAttachment', TextType::class)
            ->add('contentAttachment', TextType::class)
            ->add('documentationDetails', CollectionType::class, [
                'entry_type' => DocumentationDetailType::class,
                'allow_extra_fields' => true,
                'allow_add' => true,
            ])
            ->add('users',CollectionType::class, [
                'entry_type' => UsersType::class,
                'allow_add' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => CreateDocumentation::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }
}
