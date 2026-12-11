<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Activity;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<ActivityEntryData>
 */
final class ActivityEntryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('day', DateType::class, ['label' => 'activity.day', 'widget' => 'single_text', 'input' => 'string', 'input_format' => 'Y-m-d'])
            ->add('title', TextType::class, ['label' => 'activity.entry_title'])
            ->add('minutes', IntegerType::class, ['label' => 'activity.minutes', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ActivityEntryData::class]);
    }
}
