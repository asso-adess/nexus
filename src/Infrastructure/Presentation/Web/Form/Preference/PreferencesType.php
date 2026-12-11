<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Preference;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<PreferencesData>
 */
final class PreferencesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('digestFrequency', ChoiceType::class, ['label' => 'preference.digest', 'choices' => [
                'preference.frequency.never' => 'never',
                'preference.frequency.daily' => 'daily',
                'preference.frequency.weekly' => 'weekly',
            ]])
            ->add('quietFrom', IntegerType::class, ['label' => 'preference.quiet_from', 'required' => false])
            ->add('quietUntil', IntegerType::class, ['label' => 'preference.quiet_until', 'required' => false])
            ->add('availability', ChoiceType::class, ['label' => 'preference.availability', 'choices' => [
                'preference.availabilities.available' => 'available',
                'preference.availabilities.limited' => 'limited',
                'preference.availabilities.unavailable' => 'unavailable',
            ]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => PreferencesData::class]);
    }
}
