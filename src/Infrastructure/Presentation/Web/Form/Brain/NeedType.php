<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Brain;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<NeedData>
 */
final class NeedType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('need', TextareaType::class, ['label' => 'brain.need', 'attr' => ['rows' => 5, 'placeholder' => 'brain.need_placeholder']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => NeedData::class]);
    }
}
