<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Media;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<MediaUploadData>
 */
final class MediaUploadType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, ['label' => 'media.file', 'help' => 'media.file_help', 'attr' => ['accept' => 'image/jpeg,image/png,image/webp,image/gif']])
            ->add('alt', TextType::class, ['label' => 'media.alt', 'help' => 'media.alt_help']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => MediaUploadData::class]);
    }
}
