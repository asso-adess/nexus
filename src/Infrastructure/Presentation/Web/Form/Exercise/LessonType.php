<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Exercise;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<LessonData>
 */
final class LessonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('kind', ChoiceType::class, ['label' => 'exercise.lesson.kind', 'choices' => ['exercise.lesson.kinds.strength' => 'strength', 'exercise.lesson.kinds.improvement' => 'improvement']])
            ->add('content', TextareaType::class, ['label' => 'exercise.lesson.content', 'attr' => ['rows' => 4]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => LessonData::class]);
    }
}
