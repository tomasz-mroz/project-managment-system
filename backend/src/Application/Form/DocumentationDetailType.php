<?php


namespace App\Application\Form;


use App\Application\CQRS\Command\DocumentationDetail;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DocumentationDetailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('documentationDetailUuid', TextType::class)
            ->add('documentationDetailUuidDetailType', TextType::class)
            ->add('documentationDetailUuidDetailText', TextType::class)
            ->add('documentationDetailUuidDetailContent', TextType::class)
            ->add('documentationDetailUuidDetailFilename', TextType::class)
            ->add('documentationDetailUuidDetailFileLocation', TextType::class)
            ->add('documentationDetailUuidDetailIndex', NumberType::class)
            ->add('documentationDetailUuidTableColumn', NumberType::class)
            ->add('documentationDetailUuidDetailTextSecond', TextType::class)
            ->add('documentationDetailUuidDetailTextThird', TextType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => DocumentationDetail::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }
}
