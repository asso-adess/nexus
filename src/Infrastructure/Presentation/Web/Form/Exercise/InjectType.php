<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Exercise;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<InjectData>
 */
final class InjectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'exercise.inject.title_field'])
            ->add('message', TextareaType::class, ['label' => 'exercise.inject.message', 'attr' => ['rows' => 4]])
            ->add('offsetMinutes', IntegerType::class, ['label' => 'exercise.inject.offset', 'attr' => ['min' => 0, 'max' => 10080]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => InjectData::class]);
    }
}
