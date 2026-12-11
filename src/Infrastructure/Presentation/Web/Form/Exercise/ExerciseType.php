<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Exercise;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<ExerciseData>
 */
final class ExerciseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'exercise.title_field'])
            ->add('scenario', TextareaType::class, ['label' => 'exercise.scenario', 'attr' => ['rows' => 8]])
            ->add('scheduledOn', DateType::class, ['label' => 'exercise.scheduled_on', 'widget' => 'single_text', 'input' => 'string', 'input_format' => 'Y-m-d']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ExerciseData::class]);
    }
}
