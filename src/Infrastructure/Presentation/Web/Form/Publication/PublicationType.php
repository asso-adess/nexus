<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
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
        if (!$options['editing']) {
            $builder->add('language', ChoiceType::class, ['label' => 'publication.language', 'choices' => $options['languages'], 'choice_translation_domain' => false]);
        }
        $builder
            ->add('title', TextType::class, ['label' => 'publication.title_field'])
            ->add('excerpt', TextareaType::class, ['label' => 'publication.excerpt', 'required' => false, 'help' => 'publication.excerpt_help', 'attr' => ['rows' => 2]])
            ->add('coverId', ChoiceType::class, ['label' => 'publication.cover', 'choices' => $options['media'], 'required' => false, 'placeholder' => 'publication.no_image', 'choice_translation_domain' => false]);
        if ($options['editing']) {
            $builder->add('blocks', CollectionType::class, [
                'label' => 'publication.blocks',
                'entry_type' => ContentBlockType::class,
                'entry_options' => ['label' => false, 'media' => $options['media']],
                'allow_add' => true,
                'allow_delete' => true,
                'delete_empty' => static fn (?BlockData $block): bool => null === $block || $block->isBlank(),
                'prototype' => true,
            ]);
        } else {
            $builder->add('body', TextareaType::class, ['label' => 'publication.body', 'help' => 'publication.body_help', 'attr' => ['rows' => 8]]);
        }
        $builder
            ->add('categoryId', ChoiceType::class, ['label' => 'publication.category', 'choices' => $options['categories'], 'required' => false, 'placeholder' => 'publication.no_category', 'choice_translation_domain' => false])
            ->add('tags', TextType::class, ['label' => 'publication.tags', 'required' => false, 'help' => 'publication.tags_help'])
            ->add('slug', TextType::class, ['label' => 'publication.slug', 'required' => false, 'help' => 'publication.slug_help'])
            ->add('metaTitle', TextType::class, ['label' => 'publication.meta_title', 'required' => false])
            ->add('metaDescription', TextareaType::class, ['label' => 'publication.meta_description', 'required' => false, 'attr' => ['rows' => 2]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PublicationData::class,
            'languages' => [],
            'categories' => [],
            'media' => [],
            'editing' => false,
            'validation_groups' => static fn (\Symfony\Component\Form\FormInterface $form): array => true === $form->getConfig()->getOption('editing') ? ['Default'] : ['Default', 'writing'],
        ]);
        $resolver->setAllowedTypes('media', 'array');
        $resolver->setAllowedTypes('editing', 'bool');
        $resolver->setAllowedTypes('languages', 'array');
        $resolver->setAllowedTypes('categories', 'array');
    }
}
