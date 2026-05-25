<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class ExpirationDateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('year', TextType::class, [
            'label' => 'yy',
            'constraints' => [
                new NotBlank(message: 'Année obligatoire.'),
                new Regex(pattern: '/^\d{2}$/', message: 'Année sur 2 chiffres (ex. 27).'),
            ],
        ]);

        $builder->add('month', TextType::class, [
            'label' => 'mm',
            'constraints' => [
                new NotBlank(message: 'Mois obligatoire.'),
                new Regex(pattern: '/^(0[1-9]|1[0-2])$/', message: 'Mois entre 01 et 12.'),
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
    }
}
