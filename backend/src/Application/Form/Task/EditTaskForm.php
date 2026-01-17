<?php


namespace App\Application\Form\Task;


use App\Application\Cqrs\Command\Task\EditTask;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EditTaskForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => EditTask::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }

    public function getParent()
    {
        return CreateTaskForm::class;
    }
}