<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Habilitation;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<GrantHabilitationData>
 */
final class GrantHabilitationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, ['label' => 'account.email'])
            ->add('role', ChoiceType::class, ['label' => 'habilitation.role', 'choices' => [
                'habilitation.roles.member' => 'member',
                'habilitation.roles.coordinator' => 'coordinator',
                'habilitation.roles.admin' => 'admin',
            ]]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => GrantHabilitationData::class]);
    }
}
