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
 * One block of an article: the fields that do not apply to its type are hidden by the `blocks`
 * Stimulus controller (and ignored by the use case).
 *
 * @extends AbstractType<BlockData>
 */
final class ContentBlockType extends AbstractType
{
    public const array TYPES = ['paragraph', 'heading', 'image', 'quote', 'video'];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, ['label' => 'publication.block.type', 'choices' => array_combine(array_map(static fn (string $type): string => 'publication.block.types.'.$type, self::TYPES), self::TYPES), 'attr' => ['data-action' => 'blocks#toggle']])
            ->add('text', TextareaType::class, ['label' => 'publication.block.text', 'required' => false, 'attr' => ['rows' => 4], 'row_attr' => ['data-for' => 'paragraph heading quote']])
            ->add('level', ChoiceType::class, ['label' => 'publication.block.level', 'choices' => ['H2' => 2, 'H3' => 3], 'choice_translation_domain' => false, 'row_attr' => ['data-for' => 'heading']])
            ->add('mediaId', ChoiceType::class, ['label' => 'publication.block.image', 'choices' => $options['media'], 'required' => false, 'placeholder' => 'publication.no_image', 'choice_translation_domain' => false, 'row_attr' => ['data-for' => 'image']])
            ->add('url', TextType::class, ['label' => 'publication.block.video', 'required' => false, 'help' => 'publication.block.video_help', 'row_attr' => ['data-for' => 'video']])
            ->add('caption', TextType::class, ['label' => 'publication.block.caption', 'required' => false, 'row_attr' => ['data-for' => 'image video']])
            ->add('author', TextType::class, ['label' => 'publication.block.author', 'required' => false, 'row_attr' => ['data-for' => 'quote']]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => BlockData::class, 'media' => []]);
        $resolver->setAllowedTypes('media', 'array');
    }
}
