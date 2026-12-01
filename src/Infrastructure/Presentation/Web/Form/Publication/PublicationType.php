<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<PublicationData>
 */
final class PublicationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('language', ChoiceType::class, ['label' => 'publication.language', 'choices' => $options['languages'], 'choice_translation_domain' => false])
            ->add('title', TextType::class, ['label' => 'publication.title_field'])
            ->add('body', TextareaType::class, ['label' => 'publication.body', 'attr' => ['rows' => 8]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => PublicationData::class, 'languages' => []]);
        $resolver->setAllowedTypes('languages', 'array');
    }
}
