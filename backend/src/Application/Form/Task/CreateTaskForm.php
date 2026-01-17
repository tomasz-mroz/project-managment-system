<?php


namespace App\Application\Form\Task;


use App\Application\CQRS\Command\Task\CreateTask;
use App\Domain\Entity\Dictionary;
use App\Application\Form\Type\BooleanType;
use App\Domain\Entity\Project;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;

class CreateTaskForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder

            ->add('users', EntityType::class, [
                'class' => User::class,
                'multiple' => true,
            ])
            ->add('startDate', DateType::class, [
                'format' => 'yyyy-MM-dd',
                'widget' => 'single_text',
            ])
            ->add('name', TextType::class)
            ->add('description', TextType::class)
            ->add('priority', EntityType::class, [
                'class' => Dictionary::class,
            ])
            ->add('project', EntityType::class, ['class' => Project::class,])
            ->add('other', TextType::class)

        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => CreateTask::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }
}
