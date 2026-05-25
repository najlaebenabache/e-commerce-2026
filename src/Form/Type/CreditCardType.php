<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Luhn;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class CreditCardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('cardNumber', TextType::class, [
            'label' => 'Card Number :',
            'constraints' => [
                new NotBlank(message: 'Le numéro de carte est obligatoire.'),
                new Luhn(message: 'Numéro de carte invalide.'),
            ],
        ]);

        $builder->add('expirationDate', ExpirationDateType::class, [
            'label' => 'Expiration Date :',
        ]);

        $builder->add('cvv', TextType::class, [
            'attr' => [
                'maxlength' => 3,
            ],
            'constraints' => [
                new NotBlank(message: 'Le CVV est obligatoire.'),
                new Regex(pattern: '/^\d{3}$/', message: 'Le CVV doit comporter 3 chiffres.'),
            ],
        ]);

        $builder->add('billingAddress', BillingAddressType::class);
        $builder->add('shippingAddress', ShippingAddressType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'label' => false,
            'enable_csrf' => true,
            'csrf_token_id' => '__pay',
            'csrf_token_parameter' => '_pay_token',
        ]);
    }
}
