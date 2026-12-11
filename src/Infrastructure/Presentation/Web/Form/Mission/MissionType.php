<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Mission;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<MissionData>
 */
final class MissionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'mission.title_field'])
            ->add('description', TextareaType::class, ['label' => 'mission.description'])
            ->add('dueOn', DateType::class, ['label' => 'mission.due_on', 'widget' => 'single_text', 'input' => 'string', 'input_format' => 'Y-m-d'])
            ->add('requiredSkill', ChoiceType::class, ['label' => 'mission.required_skill', 'choices' => $options['skills'], 'required' => false, 'placeholder' => 'mission.no_skill', 'choice_translation_domain' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => MissionData::class, 'skills' => []]);
        $resolver->setAllowedTypes('skills', 'array');
    }
}
