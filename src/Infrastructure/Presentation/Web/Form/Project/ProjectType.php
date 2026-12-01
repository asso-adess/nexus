<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Project;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<ProjectData>
 */
final class ProjectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'project.name'])
            ->add('description', TextareaType::class, ['label' => 'project.description'])
            ->add('requiredSkills', ChoiceType::class, ['label' => 'project.required_skills', 'choices' => $options['skills'], 'multiple' => true, 'expanded' => true, 'required' => false, 'translation_domain' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ProjectData::class, 'skills' => []]);
        $resolver->setAllowedTypes('skills', 'array');
    }
}
