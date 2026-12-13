<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Document;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<DocumentData>
 */
final class DocumentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', TextType::class, ['label' => 'document.reference', 'help' => 'document.reference_help'])
            ->add('title', TextType::class, ['label' => 'document.title_label'])
            ->add('classification', TextType::class, ['label' => 'document.classification', 'required' => false, 'help' => 'document.classification_help']);
        if (true === $options['with_content']) {
            $builder->add('content', TextareaType::class, ['label' => 'document.content', 'attr' => ['rows' => 12]]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DocumentData::class,
            'with_content' => true,
            'validation_groups' => static fn (FormInterface $form): array => true === $form->getConfig()->getOption('with_content') ? ['Default', 'creation'] : ['Default'],
        ]);
        $resolver->setAllowedTypes('with_content', 'bool');
    }
}
