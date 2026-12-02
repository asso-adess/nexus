<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Publication;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * A blog category: one name per language of the structure, and an optional slug.
 *
 * @extends AbstractType<BlogCategoryData>
 */
final class BlogCategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $names = $builder->create('names', FormType::class, ['label' => false]);
        /** @var array<string, string> $languages */
        $languages = $options['languages'];
        foreach ($languages as $name => $code) {
            $names->add($code, TextType::class, ['label' => 'publication.category_name', 'label_translation_parameters' => ['%language%' => $name], 'required' => false]);
        }
        $builder
            ->add($names)
            ->add('slug', TextType::class, ['label' => 'publication.slug', 'required' => false, 'help' => 'publication.category_slug_help']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => BlogCategoryData::class, 'languages' => []]);
        $resolver->setAllowedTypes('languages', 'array');
    }
}
