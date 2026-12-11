<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Theme;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<ThemeData>
 */
final class ThemeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, ['label' => 'theme.code'])
            ->add('labelFr', TextType::class, ['label' => 'theme.label_fr'])
            ->add('labelEn', TextType::class, ['label' => 'theme.label_en'])
            ->add('keywords', TextType::class, ['label' => 'theme.keywords', 'required' => false, 'help' => 'theme.keywords_help']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ThemeData::class]);
    }
}
