<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Contribution;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<ContributionData>
 */
final class ContributionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('mission', ChoiceType::class, ['label' => 'contribution.mission', 'choices' => $options['missions'], 'choice_translation_domain' => false])
            ->add('minutes', IntegerType::class, ['label' => 'contribution.minutes', 'attr' => ['min' => 1, 'max' => 1440]])
            ->add('description', TextareaType::class, ['label' => 'contribution.description']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ContributionData::class, 'missions' => []]);
        $resolver->setAllowedTypes('missions', 'array');
    }
}
